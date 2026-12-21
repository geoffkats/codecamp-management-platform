<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\User;
use App\Services\Assessments\QuestionWriter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PythonAdvancedDjangoSeeder extends Seeder
{
    private const QUIZ_SIZE = 10;

    private const BASE_TAGS = ['python-advanced-django', 'python'];

    /**
     * Python Advanced for Django — 10 lessons, one 10-question quiz each, no assignments.
     *
     * php artisan db:seed --class=PythonAdvancedDjangoSeeder
     */
    public function run(): void
    {
        $instructor = $this->resolveInstructor();

        if (! $instructor) {
            $this->command->error('No users found. Create at least one teacher or admin before seeding this course.');

            return;
        }

        $data = require database_path('seeders/data/python-advanced-django/lessons.php');
        $bank = require database_path('seeders/data/python-advanced-django/questions.php');
        $writer = app(QuestionWriter::class);

        $course = $this->seedCourse($instructor, $data['course']);
        $this->command->info("Using course: {$course->title} (ID {$course->id})");

        Assessment::query()
            ->where('course_id', $course->id)
            ->where('assessment_type', 'assignment')
            ->delete();

        $globalOrder = 1;

        foreach ($data['modules'] as $moduleIndex => $moduleData) {
            $module = CourseModule::updateOrCreate(
                ['course_id' => $course->id, 'title' => $moduleData['title']],
                [
                    'description' => $moduleData['description'],
                    'overview' => $moduleData['overview'],
                    'order_index' => $moduleIndex + 1,
                    'estimated_duration_hours' => $moduleData['hours'],
                    'is_active' => true,
                    'approval_status' => 'approved',
                    'approved_at' => now(),
                    'approved_by' => $instructor->id,
                ]
            );

            foreach ($moduleData['lessons'] as $lessonIndex => $lessonData) {
                $lesson = $this->seedLesson($course, $module, $lessonIndex, $globalOrder, $lessonData, $instructor);
                $quiz = $this->seedQuiz($lesson, $globalOrder);
                $ids = $this->seedBankQuestions($writer, $bank[$globalOrder] ?? [], $globalOrder, $course, $module, $instructor);
                $this->syncPinnedQuestions($quiz, $ids);

                $this->command->info("Seeded lesson {$globalOrder}: {$lesson->title} (".count($ids).' quiz questions)');
                $globalOrder++;
            }
        }

        $this->command->info('Python Advanced for Django is ready. Quizzes only, no assignments.');
    }

    private function seedCourse(User $instructor, array $payload): Course
    {
        $existing = Course::query()
            ->where('slug', $payload['slug'])
            ->orWhere('title', $payload['title'])
            ->first();

        $payload += [
            'price' => 0.00,
            'is_published' => true,
            'enrollment_type' => 'invite_only',
            'approval_status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $instructor->id,
        ];

        if ($existing) {
            $existing->fill($payload);
            if (! $existing->instructor_id) {
                $existing->instructor_id = $instructor->id;
            }
            $existing->save();

            return $existing;
        }

        $payload['instructor_id'] = $instructor->id;

        return Course::create($payload);
    }

    private function seedLesson(Course $course, CourseModule $module, int $lessonIndex, int $globalOrder, array $lessonData, User $instructor): Lesson
    {
        return Lesson::updateOrCreate(
            ['course_id' => $course->id, 'slug' => Str::slug($lessonData['title'])],
            [
                'module_id' => $module->id,
                'title' => $lessonData['title'],
                'content' => $lessonData['content'],
                'summary' => $lessonData['summary'],
                'question_of_day' => $lessonData['question_of_day'],
                'objectives' => $lessonData['objectives'],
                'implementation_guidance' => $lessonData['guidance'],
                'lesson_type' => 'text',
                'difficulty_level' => $lessonData['difficulty'],
                'duration_minutes' => $lessonData['minutes'],
                'order' => $globalOrder,
                'order_index' => $lessonIndex + 1,
                'is_published' => true,
                'is_free_preview' => $globalOrder === 1,
                'is_locked' => false,
                'is_active' => true,
                'approval_status' => 'approved',
                'approved_at' => now(),
                'approved_by' => $instructor->id,
            ]
        );
    }

    private function seedQuiz(Lesson $lesson, int $number): Assessment
    {
        return Assessment::updateOrCreate(
            ['course_id' => $lesson->course_id, 'lesson_id' => $lesson->id, 'assessment_type' => 'quiz'],
            [
                'title' => "Lesson {$number} Quiz",
                'description' => '10 straightforward questions from this lesson. You need 70% to pass and can try 3 times.',
                'max_attempts' => 3,
                'time_limit_minutes' => 15,
                'passing_score' => 70,
                'xp_reward' => 40,
                'is_required' => true,
                'show_results_immediately' => true,
                'show_correct_answers' => true,
                'allow_review' => true,
                'is_randomized' => false,
                'shuffle_options' => true,
                'is_locked' => false,
                'questions_per_attempt' => self::QUIZ_SIZE,
                'approval_status' => 'approved',
                'approved_at' => now(),
            ]
        );
    }

    /**
     * @return array<int, int>
     */
    private function seedBankQuestions(QuestionWriter $writer, array $rows, int $lessonNumber, Course $course, CourseModule $module, User $instructor): array
    {
        $ids = [];

        foreach (array_slice($rows, 0, self::QUIZ_SIZE) as $index => $row) {
            [$kind, $difficulty, $text, $answer, $explanation] = $row;
            $key = sprintf('pyadv-L%d-Q%02d', $lessonNumber, $index + 1);

            $existing = Question::withTrashed()->where('settings->bank_key', $key)->first();
            if ($existing?->trashed()) {
                $existing->restore();
            }

            $type = $kind === 'tf' ? 'true_false' : 'multiple_choice';

            $question = $writer->save(
                $existing,
                [
                    'question_text' => $text,
                    'question_type' => $type,
                    'points' => 10,
                    'difficulty' => $difficulty,
                    'status' => 'active',
                    'explanation' => $explanation,
                    'order' => $index + 1,
                    'settings' => ['bank_key' => $key],
                    'created_by' => $existing?->created_by ?? $instructor->id,
                ],
                $this->optionsFor($kind, $answer, $key, $existing),
                array_merge(self::BASE_TAGS, ['lesson-'.$lessonNumber]),
                [['course_id' => $course->id, 'course_module_id' => $module->id]],
            );

            $ids[] = $question->id;
        }

        return $ids;
    }

    /**
     * @param  array<int, int>  $questionIds
     */
    private function syncPinnedQuestions(Assessment $assessment, array $questionIds): void
    {
        $sync = [];
        foreach (array_values($questionIds) as $index => $id) {
            $id = (int) $id;
            if ($id > 0) {
                $sync[$id] = ['position' => $index + 1];
            }
        }

        $assessment->questions()->sync($sync);
    }

    /**
     * @return array<int, array{id: int|null, option_text: string, is_correct: bool}>
     */
    private function optionsFor(string $kind, mixed $answer, string $key, ?Question $existing): array
    {
        if ($kind === 'tf') {
            $options = [
                ['option_text' => 'True', 'is_correct' => $answer === true],
                ['option_text' => 'False', 'is_correct' => $answer === false],
            ];
        } else {
            $options = array_map(fn (string $option) => [
                'option_text' => ltrim($option, '*'),
                'is_correct' => str_starts_with($option, '*'),
            ], $answer);

            mt_srand(crc32($key));
            shuffle($options);
            mt_srand();
        }

        $existingIds = $existing
            ? $existing->options()->pluck('id', 'option_text')->all()
            : [];

        return array_map(fn (array $option) => $option + ['id' => $existingIds[$option['option_text']] ?? null], $options);
    }

    private function resolveInstructor(): ?User
    {
        return User::whereHas('roles', function ($query) {
            $query->where('name', 'admin');
        })->orderBy('id')->first()
            ?? User::whereHas('roles', function ($query) {
                $query->whereIn('name', ['teacher', 'ict_teacher']);
            })->orderBy('id')->first()
            ?? User::query()->orderBy('id')->first();
    }
}
