<?php

namespace App\Observers;

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use App\Services\LessonCompletionService;

class AssessmentAttemptObserver
{
    private static bool $syncing = false;

    public function saved(AssessmentAttempt $attempt): void
    {
        if (self::$syncing) {
            return;
        }

        $completed = $attempt->status === 'completed' || $attempt->completed_at !== null;
        if (! $completed) {
            return;
        }

        if (! $attempt->wasRecentlyCreated && ! $attempt->wasChanged(['status', 'completed_at', 'is_passed', 'score'])) {
            return;
        }

        $assessment = $attempt->relationLoaded('assessment')
            ? $attempt->assessment
            : Assessment::withTrashed()->find($attempt->assessment_id);
        $user = User::find($attempt->user_id);

        if (! $assessment || ! $user) {
            return;
        }

        self::$syncing = true;

        try {
            $service = app(LessonCompletionService::class);

            if ($assessment->lesson_id) {
                $lesson = Lesson::find($assessment->lesson_id);
                if ($lesson) {
                    $service->completeIfEligible($user, $lesson);
                }

                return;
            }

            if ($assessment->course_id) {
                $course = Course::find($assessment->course_id);
                if ($course) {
                    $service->updateCourseProgress($user, $course);
                }
            }
        } finally {
            self::$syncing = false;
        }
    }
}
