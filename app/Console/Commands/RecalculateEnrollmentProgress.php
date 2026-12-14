<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\User;
use App\Services\LessonCompletionService;
use Illuminate\Console\Command;

class RecalculateEnrollmentProgress extends Command
{
    protected $signature = 'progress:recalculate-enrollments
                            {--user= : Limit to a single user id}
                            {--course= : Limit to a single course id}
                            {--dry-run : Show mismatches without writing}
                            {--only-false-complete : Only rows marked complete/100% while lessons remain}
                            {--backfill-assignment-xp : Award missing assignment submission XP}';

    protected $description = 'Recalculate course enrollment progress from completed lessons (clears false 100% / completed_at)';

    public function handle(LessonCompletionService $completion): int
    {
        if ($this->option('backfill-assignment-xp') && ! $this->option('dry-run')) {
            $awarded = $this->backfillAssignmentXp();
            $this->info("assignment_xp_awarded={$awarded}");
        }

        $dryRun = (bool) $this->option('dry-run');
        $onlyFalse = (bool) $this->option('only-false-complete');
        $userId = $this->option('user') ? (int) $this->option('user') : null;
        $courseId = $this->option('course') ? (int) $this->option('course') : null;

        $query = CourseEnrollment::query()->orderBy('id');
        if ($userId) {
            $query->where('user_id', $userId);
        }
        if ($courseId) {
            $query->where('course_id', $courseId);
        }
        if ($onlyFalse) {
            $query->where(function ($q) {
                $q->whereNotNull('completed_at')->orWhere('progress_percentage', '>=', 100);
            });
        }

        $checked = 0;
        $changed = 0;

        $query->chunkById(100, function ($enrollments) use ($completion, $dryRun, &$checked, &$changed) {
            foreach ($enrollments as $enrollment) {
                $checked++;
                $user = User::find($enrollment->user_id);
                $course = Course::find($enrollment->course_id);
                if (! $user || ! $course) {
                    continue;
                }

                $beforePct = (float) $enrollment->progress_percentage;
                $beforeDone = (int) $enrollment->lessons_completed;
                $beforeCompletedAt = $enrollment->completed_at;

                if ($dryRun) {
                    $lessonIds = \App\Models\Lesson::whereHas('module', fn ($q) => $q->where('course_id', $course->id))
                        ->pluck('id')
                        ->all();
                    $total = count($lessonIds);
                    if ($total === 0) {
                        continue;
                    }
                    $done = count($completion->completedLessonIds($user, $lessonIds));
                    $actualPct = $done >= $total ? 100.0 : round(($done / $total) * 100, 2);
                    $shouldComplete = $done >= $total;
                    $mismatch = abs($beforePct - $actualPct) > 0.01
                        || $beforeDone !== $done
                        || ((bool) $beforeCompletedAt) !== $shouldComplete;

                    if ($mismatch) {
                        $changed++;
                        $this->line(sprintf(
                            'user=%d course=%d stored=%.2f/%d completed_at=%s -> actual=%.2f/%d/%d complete=%s',
                            $user->id,
                            $course->id,
                            $beforePct,
                            $beforeDone,
                            $beforeCompletedAt ? 'yes' : 'no',
                            $actualPct,
                            $done,
                            $total,
                            $shouldComplete ? 'yes' : 'no'
                        ));
                    }

                    continue;
                }

                $completion->updateCourseProgress($user, $course);
                $enrollment->refresh();

                if (
                    abs($beforePct - (float) $enrollment->progress_percentage) > 0.01
                    || $beforeDone !== (int) $enrollment->lessons_completed
                    || (bool) $beforeCompletedAt !== (bool) $enrollment->completed_at
                ) {
                    $changed++;
                    $this->line(sprintf(
                        'fixed user=%d course=%d %.2f→%.2f lessons %d→%d completed_at %s→%s',
                        $user->id,
                        $course->id,
                        $beforePct,
                        (float) $enrollment->progress_percentage,
                        $beforeDone,
                        (int) $enrollment->lessons_completed,
                        $beforeCompletedAt ? 'yes' : 'no',
                        $enrollment->completed_at ? 'yes' : 'no'
                    ));
                }
            }
        });

        $this->info(($dryRun ? 'Dry run: ' : '')."checked={$checked} changed={$changed}");

        return self::SUCCESS;
    }

    private function backfillAssignmentXp(): int
    {
        $points = app(\App\Services\PointsService::class);
        $awarded = 0;

        \App\Models\AssessmentAttempt::query()
            ->where('status', 'completed')
            ->whereHas('assessment', fn ($q) => $q->where('assessment_type', 'assignment'))
            ->with('assessment.lesson.module')
            ->orderBy('id')
            ->chunkById(100, function ($attempts) use ($points, &$awarded) {
                foreach ($attempts as $attempt) {
                    if (! $attempt->assessment || ! $attempt->user_id) {
                        continue;
                    }
                    if ($points->awardAssignmentSubmissionXp((int) $attempt->user_id, $attempt->assessment)) {
                        $awarded++;
                    }
                }
            });

        return $awarded;
    }
}
