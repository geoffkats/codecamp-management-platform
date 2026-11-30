<?php

namespace App\Livewire\Submissions;

use App\Models\AssignmentSubmission;
use App\Models\AssessmentAttempt;
use App\Models\CodeCamp;
use App\Models\Grade;
use App\Services\Assessments\AttemptGradeRecorder;
use App\Services\TrainerSubmissionQueue;
use App\Support\LetterGrade;
use App\Support\ProgramScope;
use App\Support\SubmissionAccess;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    /** Assessment types shown on the submissions page (includes learning surveys). */
    private const SUBMISSION_ASSESSMENT_TYPES = [
        'assignment',
        'quiz',
        'pre_project_test',
        'post_project_test',
        'rubric_assessment',
        'peer_review',
        'self_assessment',
        'survey',
        'unit_survey',
    ];

    private const SURVEY_ASSESSMENT_TYPES = [
        'survey',
        'unit_survey',
    ];

    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $filter = 'all'; // 'all', 'pending', 'graded', 'overdue'
    public $submissionType = 'all'; // 'all', 'assignment', 'assessment', 'survey'
    public $courseId = null;
    public $campId = null;
    public $recentDays = ''; // '', '1', '7', '14', '30'
    public $sortBy = 'submitted_at'; // 'submitted_at', 'due_date', 'title'
    public $sortOrder = 'desc';
    public $currentPage = 1;

    /** @var array<int, string> keys like "assignment:12" / "assessment:34" */
    public array $selected = [];

    public bool $showBulkGrade = false;
    public string $bulkPreset = 'full'; // full|pass|fail|custom
    public $bulkPercentage = 100;
    public string $bulkFeedback = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'filter' => ['except' => 'all'],
        'submissionType' => ['except' => 'all'],
        'courseId' => ['except' => null],
        'campId' => ['except' => null],
        'recentDays' => ['except' => ''],
    ];

    public function previousPage()
    {
        if ($this->currentPage > 1) {
            $this->currentPage--;
        }
    }

    public function nextPage()
    {
        $this->currentPage++;
    }

    public function gotoPage($page)
    {
        $this->currentPage = $page;
    }

    public function updatingSearch()
    {
        $this->currentPage = 1;
        $this->clearSelection();
    }

    public function updatingFilter()
    {
        $this->currentPage = 1;
        $this->clearSelection();
    }

    public function updatingSubmissionType()
    {
        $this->currentPage = 1;
        $this->clearSelection();
    }

    public function updatingCourseId()
    {
        $this->currentPage = 1;
        $this->clearSelection();
    }

    public function updatingCampId()
    {
        $this->currentPage = 1;
        $this->clearSelection();
    }

    public function updatingRecentDays()
    {
        $this->currentPage = 1;
        $this->clearSelection();
    }

    public function sort($field)
    {
        if ($this->sortBy === $field) {
            $this->sortOrder = $this->sortOrder === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortOrder = 'asc';
        }
    }

    public function selectionKey(string $type, int $id): string
    {
        return $type.':'.$id;
    }

    public function toggleSelected(string $type, int $id): void
    {
        if (! Auth::user()?->can('grade_submissions')) {
            return;
        }

        $key = $this->selectionKey($type, $id);
        if (in_array($key, $this->selected, true)) {
            $this->selected = array_values(array_filter($this->selected, fn ($k) => $k !== $key));
        } else {
            $this->selected[] = $key;
        }
    }

    public function clearSelection(): void
    {
        $this->selected = [];
        $this->showBulkGrade = false;
    }

    public function selectPendingOnPage(): void
    {
        if (! Auth::user()?->can('grade_submissions')) {
            return;
        }

        $keys = $this->buildFilteredSubmissions()
            ->filter(fn ($sub) => $sub['graded_at'] === null && $sub['status'] !== 'draft')
            ->forPage($this->currentPage, 15)
            ->map(fn ($sub) => $this->selectionKey($sub['type'], (int) $sub['id']))
            ->values()
            ->all();

        $this->selected = array_values(array_unique(array_merge($this->selected, $keys)));
    }

    public function selectAllPendingFiltered(): void
    {
        if (! Auth::user()?->can('grade_submissions')) {
            return;
        }

        $this->selected = $this->buildFilteredSubmissions()
            ->filter(fn ($sub) => $sub['graded_at'] === null && $sub['status'] !== 'draft')
            ->map(fn ($sub) => $this->selectionKey($sub['type'], (int) $sub['id']))
            ->values()
            ->all();
    }

    public function openBulkGrade(): void
    {
        if ($this->selected === [] || ! Auth::user()?->can('grade_submissions')) {
            return;
        }

        $this->bulkPreset = 'full';
        $this->bulkPercentage = 100;
        $this->bulkFeedback = '';
        $this->showBulkGrade = true;
    }

    public function setBulkPreset(string $value): void
    {
        if (! in_array($value, ['full', 'pass', 'fail', 'custom'], true)) {
            return;
        }

        $this->bulkPreset = $value;
        $this->bulkPercentage = match ($value) {
            'full' => 100,
            'pass' => 70,
            'fail' => 0,
            default => (float) $this->bulkPercentage,
        };
    }

    public function applyBulkGrades(): void
    {
        $user = Auth::user();
        if (! $user?->can('grade_submissions') || $this->selected === []) {
            return;
        }

        $percentage = match ($this->bulkPreset) {
            'full' => 100.0,
            'pass' => 70.0,
            'fail' => 0.0,
            default => (float) $this->bulkPercentage,
        };

        $this->validate([
            'bulkPercentage' => 'nullable|numeric|min:0|max:100',
            'bulkFeedback' => 'nullable|string|max:5000',
        ]);

        if ($percentage < 0 || $percentage > 100) {
            session()->flash('error', 'Percentage must be between 0 and 100.');

            return;
        }

        $graded = 0;
        $skipped = 0;

        DB::transaction(function () use ($user, $percentage, &$graded, &$skipped) {
            foreach ($this->selected as $key) {
                [$type, $id] = array_pad(explode(':', $key, 2), 2, null);
                if (! in_array($type, ['assignment', 'assessment'], true) || ! ctype_digit((string) $id)) {
                    $skipped++;
                    continue;
                }

                $submission = $type === 'assignment'
                    ? AssignmentSubmission::with(['assignment.lesson', 'user'])->find((int) $id)
                    : AssessmentAttempt::with(['assessment.lesson', 'user'])->find((int) $id);

                if (! $submission) {
                    $skipped++;
                    continue;
                }

                try {
                    SubmissionAccess::authorizeGrade($user, $submission);
                } catch (\Throwable) {
                    $skipped++;
                    continue;
                }

                if ($type === 'assignment') {
                    if (! in_array($submission->status, ['submitted', 'graded', 'returned'], true)) {
                        $skipped++;
                        continue;
                    }
                    $this->gradeAssignmentSubmission($submission, $percentage, $user);
                } else {
                    if ($submission->status !== 'completed' && ! $submission->completed_at) {
                        $skipped++;
                        continue;
                    }
                    $this->gradeAssessmentAttempt($submission, $percentage, $user);
                }

                $graded++;
            }
        });

        TrainerSubmissionQueue::forgetCache($user);

        $this->clearSelection();
        $this->filter = 'pending';

        session()->flash(
            'message',
            $graded > 0
                ? "Graded {$graded} submission".($graded === 1 ? '' : 's').' at '.rtrim(rtrim(number_format($percentage, 1), '0'), '.').'%.'
                    .($skipped > 0 ? " Skipped {$skipped}." : '')
                : 'No submissions were graded.'.($skipped > 0 ? " Skipped {$skipped}." : '')
        );
    }

    private function gradeAssignmentSubmission(AssignmentSubmission $submission, float $percentage, $grader): void
    {
        $assignment = $submission->assignment;
        $max = (float) ($assignment->max_points ?? 100);
        $score = round(($percentage / 100) * $max, 2);
        $letter = LetterGrade::fromPercentage($percentage);

        Grade::updateOrCreate(
            [
                'user_id' => $submission->user_id,
                'course_id' => $assignment->course_id,
                'gradeable_type' => AssignmentSubmission::class,
                'gradeable_id' => $submission->id,
            ],
            [
                'score' => $score,
                'max_score' => $max,
                'percentage' => $percentage,
                'letter_grade' => $letter,
                'feedback' => json_encode(['feedback' => $this->bulkFeedback !== '' ? $this->bulkFeedback : null, 'bulk' => true]),
                'graded_by' => $grader->id,
                'graded_at' => now(),
                'is_final' => true,
            ]
        );

        $submission->update([
            'points_earned' => $score,
            'feedback' => $this->bulkFeedback !== '' ? $this->bulkFeedback : $submission->feedback,
            'status' => 'graded',
            'graded_at' => now(),
            'graded_by' => $grader->id,
        ]);

        $this->awardBulkXpIfNeeded($submission->user, $assignment, $percentage, null);
    }

    private function gradeAssessmentAttempt(AssessmentAttempt $attempt, float $percentage, $grader): void
    {
        $max = (float) $attempt->maxScore();
        $score = round(($percentage / 100) * $max, 2);

        app(AttemptGradeRecorder::class)->record(
            $attempt,
            $score,
            $this->bulkFeedback !== '' ? $this->bulkFeedback : null,
            $grader,
            null,
            $max,
            ['bulk' => true],
        );

        $attempt->refresh();
        $assessment = $attempt->assessment;
        $answers = $attempt->answers ?? [];
        $this->awardBulkXpIfNeeded($attempt->user, $assessment, $percentage, $answers, $attempt);
    }

    private function awardBulkXpIfNeeded($student, $gradable, float $percentage, ?array $answers, ?AssessmentAttempt $attempt = null): void
    {
        $xpReward = $gradable->xp_reward ?? ($gradable->lesson?->xp_reward ?? null);
        $alreadyAwarded = ! empty($answers['xp_awarded'] ?? null);

        if ($percentage < 70 || ! $xpReward || $alreadyAwarded) {
            return;
        }

        $courseId = (int) ($gradable->course_id ?? $gradable->lesson?->module?->course_id ?? 0);
        $lessonId = $gradable->lesson_id ? (int) $gradable->lesson_id : null;

        if ($courseId > 0) {
            app(\App\Services\PointsService::class)->awardTrackedCourseXp(
                (int) $student->id,
                $courseId,
                (int) $xpReward,
                'quiz_completed',
                $lessonId,
                ['source' => 'bulk_grading']
            );
        }

        if ($attempt) {
            $answers = $attempt->answers ?? [];
            $answers['xp_awarded'] = true;
            $attempt->update(['answers' => $answers]);
        }
    }

    private function applyStaffCourseConstraint($query, string $relation): void
    {
        $user = Auth::user();

        $query->whereHas($relation, fn ($q) => $q->accessibleBy($user));
    }

    private function scopedStudentUserIds(): ?array
    {
        $user = Auth::user();

        // Prefer staff identity over leftover student role on converted accounts.
        if ($user->isAdmin() || $user->isSupervisor()) {
            return null;
        }

        if (! $user->isTeacher()) {
            return null;
        }

        return \App\Models\User::query()
            ->whereHas('studentProfile', fn ($q) => ProgramScope::applyStudentProfileScope($q, $user))
            ->pluck('id')
            ->all();
    }

    private function getAssignmentSubmissions()
    {
        $user = Auth::user();
        $query = AssignmentSubmission::query();
        $scopedStudentIds = $this->scopedStudentUserIds();
        $clubContext = ProgramScope::isClubFacilitatorContext($user);

        // Staff checks first — converted accounts may still have the student role.
        if ($user->isAdmin() || $user->isSupervisor()) {
            // no course ownership filter
        } elseif ($clubContext) {
            $clubStudentIds = ProgramScope::clubStudentUserIds($user);
            $query->whereIn('user_id', $clubStudentIds ?: [-1]);
        } elseif ($user->isTeacher()) {
            $this->applyStaffCourseConstraint($query, 'assignment.course');
        } elseif ($user->isStudent()) {
            $query->where('user_id', $user->id);
        } else {
            $query->where('user_id', $user->id);
        }

        if ($scopedStudentIds !== null && ! $clubContext && $user->isTeacher()) {
            // Soft filter: if scope resolves students, apply it; never wipe course results to empty by mistake.
            if ($scopedStudentIds !== []) {
                $query->whereIn('user_id', $scopedStudentIds);
            }
        }

        if ($this->search) {
            $query->where(function ($outer) {
                $outer->whereHas('assignment', function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%');
                })->orWhereHas('user', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
            });
        }

        // Only show submitted assignments (not drafts)
        $query->whereIn('status', ['submitted', 'graded', 'returned']);

        if ($this->courseId) {
            $query->whereHas('assignment', fn ($q) => $q->where('course_id', $this->courseId));
        }

        if ($this->campId) {
            $query->whereExists(function ($sub) {
                $sub->selectRaw('1')
                    ->from('course_enrollments')
                    ->join('assignments', 'assignments.course_id', '=', 'course_enrollments.course_id')
                    ->whereColumn('assignments.id', 'assignment_submissions.assignment_id')
                    ->whereColumn('course_enrollments.user_id', 'assignment_submissions.user_id')
                    ->where('course_enrollments.camp_id', $this->campId);
            });
        }

        if ($this->recentDays !== '' && ctype_digit((string) $this->recentDays)) {
            $query->where('submitted_at', '>=', now()->subDays((int) $this->recentDays));
        }

        return $query->with(['assignment.course.instructor', 'user', 'grader'])->get();
    }

    private function getAssessmentSubmissions()
    {
        $user = Auth::user();
        $scopedStudentIds = $this->scopedStudentUserIds();
        $clubContext = ProgramScope::isClubFacilitatorContext($user);

        $types = match ($this->submissionType) {
            'survey' => self::SURVEY_ASSESSMENT_TYPES,
            'assessment' => array_values(array_diff(self::SUBMISSION_ASSESSMENT_TYPES, self::SURVEY_ASSESSMENT_TYPES)),
            default => self::SUBMISSION_ASSESSMENT_TYPES,
        };

        $query = AssessmentAttempt::query()
            ->whereHas('assessment', fn ($q) => $q->whereIn('assessment_type', $types))
            ->where(function ($q) {
                $q->where('status', 'completed')
                    ->orWhereNotNull('completed_at');
            });

        if ($user->isAdmin() || $user->isSupervisor()) {
            // unscoped
        } elseif ($clubContext) {
            $clubStudentIds = ProgramScope::clubStudentUserIds($user);
            $query->whereIn('user_id', $clubStudentIds ?: [-1]);
        } elseif ($user->isIctTeacher()) {
            $query->visibleTo($user);
        } elseif ($user->isTeacher()) {
            $query->where(function ($q) use ($user) {
                $q->where(function ($st) {
                    $st->whereNull('student_type')
                        ->orWhere('student_type', '!=', 'ict');
                })->whereHas('assessment.course', fn ($courseQuery) => $courseQuery->accessibleBy($user));
            });

            if ($scopedStudentIds !== null && $scopedStudentIds !== []) {
                $query->whereIn('user_id', $scopedStudentIds);
            }
        } elseif ($user->isStudent()) {
            $query->where('user_id', $user->id);
        } else {
            $query->where('user_id', $user->id);
        }

        if ($this->search) {
            $query->where(function ($outer) {
                $outer->whereHas('assessment', function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%');
                })->orWhereHas('user', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
            });
        }

        if ($this->courseId) {
            $query->whereHas('assessment', fn ($q) => $q->where('course_id', $this->courseId));
        }

        if ($this->campId) {
            $query->whereExists(function ($sub) {
                $sub->selectRaw('1')
                    ->from('course_enrollments')
                    ->join('assessments', 'assessments.course_id', '=', 'course_enrollments.course_id')
                    ->whereColumn('assessments.id', 'assessment_attempts.assessment_id')
                    ->whereColumn('course_enrollments.user_id', 'assessment_attempts.user_id')
                    ->where('course_enrollments.camp_id', $this->campId);
            });
        }

        if ($this->recentDays !== '' && ctype_digit((string) $this->recentDays)) {
            $since = now()->subDays((int) $this->recentDays);
            $query->where(function ($q) use ($since) {
                $q->where('completed_at', '>=', $since)
                    ->orWhere(function ($inner) use ($since) {
                        $inner->whereNull('completed_at')->where('updated_at', '>=', $since);
                    });
            });
        }

        return $query->with(['assessment.course.instructor', 'user'])->get();
    }

    private function buildAllSubmissions()
    {
        $allSubmissions = collect();

        if ($this->submissionType === 'all' || $this->submissionType === 'assignment') {
            foreach ($this->getAssignmentSubmissions() as $sub) {
                $allSubmissions->push([
                    'type' => 'assignment',
                    'id' => $sub->id,
                    'title' => $sub->assignment->title,
                    'course' => $sub->assignment->course,
                    'user' => $sub->user,
                    'submitted_at' => $sub->submitted_at,
                    'due_date' => $sub->assignment->due_date,
                    'status' => $sub->status,
                    'graded_at' => $sub->graded_at,
                    'score' => $sub->points_earned,
                    'max_score' => $sub->assignment->max_points ?? 100,
                    'percentage' => ($sub->graded_at && ($sub->assignment->max_points ?? 0) > 0)
                        ? round(((float) $sub->points_earned / $sub->assignment->max_points) * 100, 1)
                        : null,
                    'feedback' => $sub->feedback,
                    'attachments' => $this->normalizeAttachmentList($sub->attachments),
                    'content' => $sub->content,
                    'grader' => $sub->grader,
                    'submission' => $sub,
                ]);
            }
        }

        if (in_array($this->submissionType, ['all', 'assessment', 'survey'], true)) {
            foreach ($this->getAssessmentSubmissions() as $attempt) {
                $assessment = $attempt->assessment;
                if (! $assessment) {
                    continue;
                }

                $answers = $attempt->answers ?? [];
                $submittedAt = isset($answers['submitted_at'])
                    ? \Carbon\Carbon::parse($answers['submitted_at'])
                    : ($attempt->completed_at ?? $attempt->updated_at);

                $allSubmissions->push([
                    'type' => 'assessment',
                    'assessment_type' => $assessment->assessment_type,
                    'id' => $attempt->id,
                    'title' => $assessment->title,
                    'course' => $assessment->course,
                    'user' => $attempt->user,
                    'submitted_at' => $submittedAt,
                    'due_date' => $assessment->due_date,
                    'status' => $attempt->score === null ? 'pending' : 'graded',
                    'graded_at' => $attempt->score !== null ? $attempt->updated_at : null,
                    'score' => $attempt->scoreAsPoints(),
                    'max_score' => $attempt->maxScore(),
                    'percentage' => $attempt->scorePercentage(),
                    'feedback' => $attempt->graderFeedback(),
                    'attachments' => $this->normalizeAttachmentList($attempt->submissionFiles()),
                    'content' => $attempt->submissionText() ?: null,
                    'grader' => null,
                    'submission' => $attempt,
                ]);
            }
        }

        return $allSubmissions;
    }

    private function buildFilteredSubmissions($allSubmissions = null)
    {
        $allSubmissions = $allSubmissions ?? $this->buildAllSubmissions();

        $filtered = match ($this->filter) {
            'pending' => $allSubmissions->filter(fn ($sub) => $sub['graded_at'] === null && $sub['status'] !== 'draft'),
            'graded' => $allSubmissions->filter(fn ($sub) => $sub['graded_at'] !== null),
            'overdue' => $allSubmissions->filter(function ($sub) {
                return $sub['due_date'] && $sub['due_date']->isPast() && $sub['graded_at'] === null && $sub['status'] !== 'draft';
            }),
            default => $allSubmissions,
        };

        $sorted = $filtered->sortBy(function ($sub) {
            return match ($this->sortBy) {
                'title' => strtolower($sub['title']),
                'due_date' => $sub['due_date']?->timestamp ?? 0,
                default => $sub['submitted_at']?->timestamp ?? 0,
            };
        });

        return $this->sortOrder === 'desc' ? $sorted->reverse()->values() : $sorted->values();
    }

    public function render()
    {
        $allSubmissions = $this->buildAllSubmissions();

        $stats = [
            'total' => $allSubmissions->count(),
            'pending' => $allSubmissions->where('graded_at', null)->where('status', '!=', 'draft')->count(),
            'graded' => $allSubmissions->where('graded_at', '!=', null)->count(),
            'overdue' => $allSubmissions->filter(function ($sub) {
                return $sub['due_date'] && $sub['due_date']->isPast() && $sub['graded_at'] === null && $sub['status'] !== 'draft';
            })->count(),
        ];

        $sortedSubmissions = $this->buildFilteredSubmissions($allSubmissions);

        // Paginate manually
        $perPage = 15;
        $currentPage = $this->currentPage;
        $items = $sortedSubmissions->forPage($currentPage, $perPage);
        $total = $sortedSubmissions->count();

        // Get available courses for filter
        $user = Auth::user();
        $clubContext = ProgramScope::isClubFacilitatorContext($user);
        $clubStudentIds = $clubContext ? ProgramScope::clubStudentUserIds($user) : [];

        $courses = match (true) {
            $user->isAdmin() || $user->isSupervisor() => \App\Models\Course::query()->orderBy('title')->get(),
            $clubContext => \App\Models\Course::whereHas('enrollments', fn ($q) => $q->whereIn('user_id', $clubStudentIds ?: [-1]))->orderBy('title')->get(),
            $user->isTeacher() => \App\Models\Course::accessibleBy($user)->orderBy('title')->get(),
            default => \App\Models\Course::whereHas('enrollments', fn ($q) => $q->where('user_id', $user->id))->orderBy('title')->get(),
        };

        $showCampFilter = ProgramScope::context($user) !== 'codeclub';

        $camps = $showCampFilter
            ? CodeCamp::orderByDesc('start_date')->get(['id', 'name'])
            : collect();

        return view('livewire.submissions.index', [
            'submissions' => $items,
            'stats' => $stats,
            'totalPages' => ceil($total / $perPage),
            'currentPage' => $currentPage,
            'total' => $total,
            'courses' => $courses,
            'camps' => $camps,
            'showCampFilter' => $showCampFilter,
            'selectedCount' => count($this->selected),
            'canBulkGrade' => Auth::user()?->can('grade_submissions') ?? false,
        ]);
    }

    /**
     * Normalize mixed attachment payloads (string paths or {path, name} arrays)
     * into a consistent list for Storage::url() / display.
     *
     * @param  mixed  $attachments
     * @return array<int, array{path: string, name: string}>
     */
    private function normalizeAttachmentList($attachments): array
    {
        if (! is_array($attachments) || $attachments === []) {
            return [];
        }

        $normalized = [];

        foreach ($attachments as $file) {
            if (is_string($file) && $file !== '') {
                $normalized[] = [
                    'path' => $file,
                    'name' => basename($file),
                ];
                continue;
            }

            if (! is_array($file)) {
                continue;
            }

            $path = $file['path'] ?? $file['url'] ?? null;
            if (! is_string($path) || $path === '') {
                continue;
            }

            $name = $file['name'] ?? $file['original_name'] ?? basename($path);
            $normalized[] = [
                'path' => $path,
                'name' => is_string($name) && $name !== '' ? $name : basename($path),
            ];
        }

        return $normalized;
    }
}
