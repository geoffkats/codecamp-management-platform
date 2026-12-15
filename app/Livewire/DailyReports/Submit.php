<?php

namespace App\Livewire\DailyReports;

use App\Models\CampEnrollment;
use App\Models\CodeCamp;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\DailyReport;
use App\Models\DailyReportAttachment;
use App\Models\DailyReportAttendance;
use App\Models\DailyReportIssue;
use App\Models\DailyReportMention;
use App\Models\User;
use App\Services\AttendanceService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
class Submit extends Component
{
    use WithFileUploads;

    public $reportDate;

    /** @var array<int, array<string, mixed>> */
    public array $classes = [];

    public $courses;

    public $staff = [];

    public $camps = [];

    public function mount(): void
    {
        $this->reportDate = now()->toDateString();
        $this->courses = $this->loadInstructorCourses();
        $this->staff = $this->loadStaff();
        $this->camps = CodeCamp::whereIn('status', ['upcoming', 'active'])->orderBy('start_date')->get(['id', 'name', 'status']);

        $campId = null;
        $activeCamps = $this->camps->where('status', 'active');
        if ($activeCamps->count() === 1) {
            $campId = $activeCamps->first()->id;
        }

        $this->classes = [$this->blankClass($campId)];

        if ($this->courses->count() === 1) {
            $this->classes[0]['courseId'] = $this->courses->first()->id;
            $this->refreshClass(0);
        }
    }

    public function updatedReportDate(): void
    {
        foreach (array_keys($this->classes) as $index) {
            $this->prefillAttendance((int) $index);
        }
    }

    public function updatedClasses($value, $key): void
    {
        if (! is_string($key)) {
            return;
        }

        if (preg_match('/^(\d+)\.courseId$/', $key, $matches)) {
            $this->refreshClass((int) $matches[1]);
        }

        if (preg_match('/^(\d+)\.campId$/', $key, $matches)) {
            $this->prefillAttendance((int) $matches[1]);
        }
    }

    public function addClass(): void
    {
        $campId = $this->classes[0]['campId'] ?? null;
        $this->classes[] = $this->blankClass($campId ? (int) $campId : null);
    }

    public function removeClass(int $index): void
    {
        if (count($this->classes) <= 1) {
            return;
        }

        unset($this->classes[$index]);
        $this->classes = array_values($this->classes);
    }

    public function addAttendanceRow(int $classIndex): void
    {
        $this->classes[$classIndex]['attendance'][] = ['student_id' => null, 'status' => 'present', 'reason' => ''];
    }

    public function addMentionRow(int $classIndex): void
    {
        $this->classes[$classIndex]['mentions'][] = ['mentionable_type' => User::class, 'mentionable_id' => null, 'role' => null, 'note' => null];
    }

    public function addIssueRow(int $classIndex): void
    {
        $this->classes[$classIndex]['issues'][] = ['title' => '', 'description' => '', 'severity' => 'normal', 'assigned_to' => null];
    }

    public function removeAttendanceRow(int $classIndex, int $index): void
    {
        unset($this->classes[$classIndex]['attendance'][$index]);
        $this->classes[$classIndex]['attendance'] = array_values($this->classes[$classIndex]['attendance']);
    }

    public function removeMentionRow(int $classIndex, int $index): void
    {
        unset($this->classes[$classIndex]['mentions'][$index]);
        $this->classes[$classIndex]['mentions'] = array_values($this->classes[$classIndex]['mentions']);
    }

    public function removeIssueRow(int $classIndex, int $index): void
    {
        unset($this->classes[$classIndex]['issues'][$index]);
        $this->classes[$classIndex]['issues'] = array_values($this->classes[$classIndex]['issues']);
    }

    public function save()
    {
        $this->validate($this->rules());

        $user = Auth::user();
        $titles = [];

        $reports = DB::transaction(function () use ($user, &$titles) {
            $saved = [];

            foreach ($this->classes as $class) {
                $report = $this->persistClass($class, $user);
                $report->loadMissing('course:id,title');
                $titles[] = $report->course?->title ?? 'Class';
                $saved[] = $report;
            }

            return $saved;
        });

        $attendance = app(AttendanceService::class);
        foreach ($reports as $report) {
            $attendance->syncFromDailyReport($report, $user);
        }

        $count = count($titles);
        session()->flash('message', 'Submitted '.$count.' '.Str::plural('class report', $count).': '.implode(', ', $titles).'.');

        return redirect()->route('dashboard');
    }

    public function rules(): array
    {
        $rules = [
            'reportDate' => 'required|date',
            'classes' => 'required|array|min:1',
            'classes.*.courseId' => [
                'required',
                'exists:courses,id',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! Course::accessibleBy(Auth::user())->where('id', $value)->exists()) {
                        $fail('You do not have access to that course.');
                    }

                    $matches = collect($this->classes)->filter(
                        fn (array $class) => (string) ($class['courseId'] ?? '') === (string) $value
                    );

                    if ($matches->count() > 1) {
                        $fail('This course is already on the form. Each class needs its own course.');
                    }
                },
            ],
            'classes.*.campId' => 'nullable',
            'classes.*.summary' => 'nullable|string',
            'classes.*.challenges' => 'nullable|string',
            'classes.*.issuesText' => 'nullable|string',
            'classes.*.followUpRequired' => 'boolean',
            'classes.*.attachments.*' => 'file|max:10240',
            'classes.*.attendance.*.student_id' => 'nullable|exists:users,id',
            'classes.*.attendance.*.status' => 'required_with:classes.*.attendance.*.student_id|in:present,absent,late',
            'classes.*.attendance.*.reason' => 'nullable|string',
            'classes.*.mentions.*.mentionable_id' => 'nullable|integer',
            'classes.*.mentions.*.mentionable_type' => 'nullable|string',
            'classes.*.mentions.*.role' => 'nullable|string',
            'classes.*.mentions.*.note' => 'nullable|string',
            'classes.*.issues.*.title' => 'nullable|string|max:255',
            'classes.*.issues.*.description' => 'nullable|string',
            'classes.*.issues.*.severity' => 'nullable|in:normal,high,critical',
            'classes.*.issues.*.assigned_to' => 'nullable|exists:users,id',
        ];

        foreach ($this->classes as $index => $class) {
            foreach (array_keys(DailyReport::PEDAGOGICAL_APPROACHES) as $key) {
                $rules["classes.{$index}.approaches.{$key}.used"] = 'boolean';
                $rules["classes.{$index}.approaches.{$key}.description"] = [
                    'nullable',
                    'string',
                    'max:500',
                    function (string $attribute, mixed $value, \Closure $fail) use ($index, $key) {
                        if (! empty($this->classes[$index]['approaches'][$key]['used']) && trim((string) $value) === '') {
                            $fail('Add a brief note on how this approach was used.');
                        }
                    },
                ];
            }
        }

        return $rules;
    }

    private function persistClass(array $class, User $user): DailyReport
    {
        $report = DailyReport::updateOrCreate(
            [
                'report_date' => $this->reportDate,
                'course_id' => $class['courseId'],
                'instructor_id' => $user->id,
            ],
            [
                'status' => 'submitted',
                'camp_id' => $class['campId'] ?: null,
                'summary' => $class['summary'] ?? '',
                'challenges' => $class['challenges'] ?? '',
                'issues' => $class['issuesText'] ?? '',
                'pedagogical_approaches' => $this->serializedApproaches($class['approaches'] ?? []),
                'follow_up_required' => (bool) ($class['followUpRequired'] ?? false),
                'submitted_at' => now(),
            ]
        );

        $report->attendance()->delete();
        $report->mentions()->delete();
        $report->reportIssues()->delete();

        foreach ($class['attendance'] ?? [] as $row) {
            if (empty($row['student_id'])) {
                continue;
            }
            DailyReportAttendance::create([
                'daily_report_id' => $report->id,
                'student_id' => $row['student_id'],
                'status' => $row['status'],
                'reason' => $row['reason'] ?? null,
                'tagged_by' => $user->id,
            ]);
        }

        foreach ($class['mentions'] ?? [] as $mention) {
            if (empty($mention['mentionable_id'])) {
                continue;
            }
            DailyReportMention::create([
                'daily_report_id' => $report->id,
                'mentionable_type' => $this->normalizeMentionableType($mention['mentionable_type'] ?? null),
                'mentionable_id' => $mention['mentionable_id'],
                'role' => $mention['role'] ?? null,
                'note' => $mention['note'] ?? null,
            ]);
        }

        foreach ($class['issues'] ?? [] as $issue) {
            if (empty($issue['title'])) {
                continue;
            }
            DailyReportIssue::create([
                'daily_report_id' => $report->id,
                'title' => $issue['title'],
                'description' => $issue['description'] ?? null,
                'severity' => $issue['severity'] ?? 'normal',
                'assigned_to' => $issue['assigned_to'] ?? null,
                'status' => 'open',
            ]);
        }

        $files = $class['attachments'] ?? [];
        if (! empty($files)) {
            $report->attachments()->delete();
            foreach ($files as $file) {
                $path = $file->store('daily-reports/'.$this->reportDate, 'public');
                DailyReportAttachment::create([
                    'daily_report_id' => $report->id,
                    'path' => $path,
                    'name' => $file->getClientOriginalName(),
                    'type' => Str::limit((string) ($file->getMimeType() ?: $file->getClientOriginalExtension() ?: 'file'), 255, ''),
                ]);
            }
        }

        return $report;
    }

    private function blankClass(int|string|null $campId = null): array
    {
        return [
            'courseId' => null,
            'campId' => $campId,
            'summary' => '',
            'challenges' => '',
            'issuesText' => '',
            'followUpRequired' => false,
            'attachments' => [],
            'approaches' => DailyReport::emptyApproaches(),
            'attendance' => [],
            'mentions' => [['mentionable_type' => User::class, 'mentionable_id' => null, 'role' => 'recognition', 'note' => null]],
            'issues' => [['title' => '', 'description' => '', 'severity' => 'normal', 'assigned_to' => null]],
        ];
    }

    private function refreshClass(int $index): void
    {
        if (! isset($this->classes[$index])) {
            return;
        }

        $courseId = (int) ($this->classes[$index]['courseId'] ?? 0);
        if ($courseId <= 0) {
            $this->classes[$index]['attendance'] = [];

            return;
        }

        $this->detectCamp($index, $courseId);
        $this->prefillAttendance($index);
    }

    private function prefillAttendance(int $index): void
    {
        if (! isset($this->classes[$index])) {
            return;
        }

        $courseId = (int) ($this->classes[$index]['courseId'] ?? 0);
        if ($courseId <= 0) {
            return;
        }

        $campId = $this->classes[$index]['campId'] ?? null;
        $rows = app(AttendanceService::class)->prefillDailyReport(
            $courseId,
            $campId ? (int) $campId : null,
            $this->reportDate
        );

        $this->classes[$index]['attendance'] = $rows ?: [['student_id' => null, 'status' => 'absent', 'reason' => '']];
    }

    private function detectCamp(int $index, int $courseId): void
    {
        $campIdsFromEnrollments = CourseEnrollment::where('course_id', $courseId)
            ->whereNotNull('camp_id')
            ->distinct()
            ->pluck('camp_id');

        if ($campIdsFromEnrollments->count() === 1) {
            $this->classes[$index]['campId'] = $campIdsFromEnrollments->first();

            return;
        }

        $studentIds = User::whereHas('enrollments', fn ($q) => $q->where('course_id', $courseId))
            ->where('student_type', 'codecamp')
            ->pluck('id');

        if ($studentIds->isEmpty()) {
            return;
        }

        $activeCampIds = CampEnrollment::whereIn('student_id', $studentIds)
            ->where('status', 'active')
            ->distinct()
            ->pluck('camp_id');

        if ($activeCampIds->count() === 1) {
            $this->classes[$index]['campId'] = $activeCampIds->first();
        }
    }

    private function serializedApproaches(array $approaches): array
    {
        $out = DailyReport::emptyApproaches();

        foreach (array_keys($out) as $key) {
            $used = (bool) ($approaches[$key]['used'] ?? false);
            $out[$key] = [
                'used' => $used,
                'description' => $used ? trim((string) ($approaches[$key]['description'] ?? '')) : '',
            ];
        }

        return $out;
    }

    private function loadStaff()
    {
        return User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['admin', 'supervisor', 'teacher', 'ict_teacher', 'instructor']);
        })->orderBy('name')->get(['id', 'name']);
    }

    private function loadInstructorCourses()
    {
        return Course::accessibleBy(Auth::user())
            ->orderBy('title')
            ->get(['id', 'title']);
    }

    private function loadCourseStudents(int $courseId)
    {
        return User::whereHas('enrollments', function ($q) use ($courseId) {
            $q->where('course_id', $courseId);
        })
            ->where('student_type', 'codecamp')
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function normalizeMentionableType(?string $type): string
    {
        if ($type === null || $type === '' || $type === 'user') {
            return User::class;
        }

        return $type;
    }

    public function render()
    {
        $studentLists = [];
        foreach ($this->classes as $index => $class) {
            $courseId = (int) ($class['courseId'] ?? 0);
            $studentLists[$index] = $courseId > 0 ? $this->loadCourseStudents($courseId) : collect();
        }

        $todaysReports = DailyReport::with('course:id,title')
            ->where('instructor_id', Auth::id())
            ->whereDate('report_date', $this->reportDate)
            ->orderBy('submitted_at')
            ->get();

        return view('livewire.daily-reports.submit', [
            'courses' => $this->courses,
            'staff' => $this->staff,
            'camps' => $this->camps,
            'studentLists' => $studentLists,
            'approachOptions' => DailyReport::PEDAGOGICAL_APPROACHES,
            'todaysReports' => $todaysReports,
            'myReports' => DailyReport::with('course:id,title')
                ->withCount('comments')
                ->where('instructor_id', Auth::id())
                ->orderByDesc('report_date')
                ->limit(10)
                ->get(),
        ]);
    }
}
