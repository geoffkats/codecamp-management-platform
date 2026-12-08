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

class PhpMysqlBackendSeeder extends Seeder
{
    private const QUIZ_SIZE = 10;

    private const EXAM_QUESTIONS_PER_ATTEMPT = 25;

    private const BASE_TAGS = ['php-mysql', 'backend', 'php'];

    private const DEFAULT_RUBRIC = [
        'Code works and meets the brief' => 40,
        'Safe practices (validation, escaping, prepared statements)' => 25,
        'Code is readable and organised' => 15,
        'Explanation and evidence' => 20,
    ];

    /**
     * Introduction to Backend Web Development with PHP and MySQL — 2 modules, 10 lessons, a 120-question bank,
     * a 10-question quiz drawn from each lesson's bank, a file-upload assignment per lesson, and a final exam
     * drawing from the whole bank.
     *
     * Safe to re-run: php artisan db:seed --class=PhpMysqlBackendSeeder
     */
    public function run(): void
    {
        $instructor = $this->resolveInstructor();

        if (! $instructor) {
            $this->command->error('No users found. Create at least one teacher or admin before seeding this course.');

            return;
        }

        $data = require database_path('seeders/data/php-mysql/lessons.php');
        $bank = require database_path('seeders/data/php-mysql/questions.php');
        $writer = app(QuestionWriter::class);

        $course = $this->seedCourse($instructor, $data['course']);
        $this->command->info("Using course: {$course->title} (ID {$course->id})");

        $globalOrder = 1;
        $allQuestionIds = [];
        $examLesson = null;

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

                if (isset($bank[$globalOrder])) {
                    $quiz = $this->seedQuiz($lesson, $globalOrder, count($bank[$globalOrder]));
                    $ids = $this->seedBankQuestions($writer, $bank[$globalOrder], $globalOrder, $course, $module, $instructor);
                    $this->syncPinnedQuestions($quiz, $ids);
                    $allQuestionIds = array_merge($allQuestionIds, $ids);
                }

                $this->seedAssignment($lesson, $lessonData['assignment'], $data['assignment_defaults']);

                if (! empty($lessonData['final_exam'])) {
                    $examLesson = $lesson;
                }

                $this->command->info("Seeded lesson {$globalOrder}: {$lesson->title}");
                $globalOrder++;
            }
        }

        if ($examLesson) {
            $exam = $this->seedFinalExam($examLesson);
            $this->syncPinnedQuestions($exam, $allQuestionIds);
            $this->command->info('Final exam pool: '.count($allQuestionIds).' questions, '.self::EXAM_QUESTIONS_PER_ATTEMPT.' per attempt.');
        }

        $this->command->info('Introduction to Backend Web Development with PHP and MySQL is ready.');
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

    private function seedQuiz(Lesson $lesson, int $number, int $poolSize): Assessment
    {
        $perAttempt = min(self::QUIZ_SIZE, $poolSize);

        return Assessment::updateOrCreate(
            ['course_id' => $lesson->course_id, 'lesson_id' => $lesson->id, 'assessment_type' => 'quiz'],
            [
                'title' => "Lesson {$number} Quiz",
                'description' => '<p>'.$perAttempt.' questions drawn at random from this lesson’s question bank. You need 70% to pass and can try 3 times.</p>',
                'max_attempts' => 3,
                'time_limit_minutes' => 20,
                'passing_score' => 70,
                'xp_reward' => 50,
                'is_required' => true,
                'show_results_immediately' => true,
                'show_correct_answers' => true,
                'allow_review' => true,
                'is_randomized' => true,
                'shuffle_options' => true,
                'is_locked' => false,
                'questions_per_attempt' => $poolSize > self::QUIZ_SIZE ? self::QUIZ_SIZE : null,
                'approval_status' => 'approved',
                'approved_at' => now(),
            ]
        );
    }

    private function seedFinalExam(Lesson $lesson): Assessment
    {
        // Use post_project_test so Lesson 10 keeps its regular quiz (unique on course+lesson+assessment_type).
        return Assessment::updateOrCreate(
            ['course_id' => $lesson->course_id, 'lesson_id' => $lesson->id, 'assessment_type' => 'post_project_test'],
            [
                'title' => 'Final Exam: Backend Web Development with PHP and MySQL',
                'description' => '<p>The final exam draws <strong>'.self::EXAM_QUESTIONS_PER_ATTEMPT.' random questions</strong> from the whole course question bank, so every attempt is different. You have 60 minutes and 2 attempts. Pass mark: 70%.</p>',
                'max_attempts' => 2,
                'time_limit_minutes' => 60,
                'passing_score' => 70,
                'xp_reward' => 200,
                'is_required' => true,
                'show_results_immediately' => true,
                'show_correct_answers' => false,
                'allow_review' => true,
                'is_randomized' => true,
                'shuffle_options' => true,
                'is_locked' => false,
                'questions_per_attempt' => self::EXAM_QUESTIONS_PER_ATTEMPT,
                'approval_status' => 'approved',
                'approved_at' => now(),
            ]
        );
    }

    /**
     * @return array<int, int> question ids in bank order
     */
    private function seedBankQuestions(QuestionWriter $writer, array $rows, int $lessonNumber, Course $course, CourseModule $module, User $instructor): array
    {
        $ids = [];

        foreach (array_values($rows) as $index => $row) {
            [$kind, $difficulty, $text, $answer, $explanation] = $row;
            $key = sprintf('php-mysql-L%d-Q%02d', $lessonNumber, $index + 1);

            $existing = Question::withTrashed()->where('settings->bank_key', $key)->first();
            if ($existing?->trashed()) {
                $existing->restore();
            }

            $type = match ($kind) {
                'tf' => 'true_false',
                'ms' => 'multiple_select',
                default => 'multiple_choice',
            };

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
     * Replace an assessment's pinned bank with exactly these question ids (idempotent re-seed).
     *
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
     * Options are shuffled with a seed derived from the question key so the order is stable
     * across re-runs, and existing option ids are reused by text so stored answers stay valid.
     *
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

    private function seedAssignment(Lesson $lesson, array $brief, array $defaults): void
    {
        $brief += $defaults;
        $fileTypes = $brief['file_types'];
        $allowUpload = (bool) ($brief['upload'] ?? true);
        $prompt = $brief['prompt'] ?? $brief['prompt_question'];

        $assessment = Assessment::updateOrCreate(
            ['course_id' => $lesson->course_id, 'lesson_id' => $lesson->id, 'assessment_type' => 'assignment'],
            [
                'title' => $brief['title'],
                'description' => $brief['description'],
                'max_attempts' => 3,
                'time_limit_minutes' => null,
                'passing_score' => 60,
                'xp_reward' => $brief['xp'],
                'is_required' => true,
                'show_results_immediately' => false,
                'show_correct_answers' => false,
                'allow_review' => true,
                'is_randomized' => false,
                'shuffle_options' => false,
                'is_locked' => false,
                'questions_per_attempt' => null,
                'approval_status' => 'approved',
                'approved_at' => now(),
                'assignment_data' => [
                    'instructions' => $brief['instructions'],
                    'submission_format' => $allowUpload ? 'file' : 'text',
                    'file_types' => $fileTypes,
                    'max_file_size' => 20,
                    'max_points' => 100,
                    'allow_text' => true,
                    'allow_files' => $allowUpload,
                    'rubric' => $brief['rubric'] ?? self::DEFAULT_RUBRIC,
                ],
            ]
        );

        $this->upsertAssignmentQuestion($assessment, 'short_answer', [
            'question_text' => $prompt,
            'points' => $allowUpload ? 20 : 100,
            'order' => 1,
            'explanation' => 'Your teacher reads this while grading your work.',
            'settings' => ['min_words' => 0, 'max_words' => 500],
        ]);

        if (! $allowUpload) {
            Question::query()
                ->where('assessment_id', $assessment->id)
                ->where('question_type', 'file_upload')
                ->delete();

            return;
        }

        $this->upsertAssignmentQuestion($assessment, 'file_upload', [
            'question_text' => $brief['upload_question'],
            'points' => 80,
            'order' => 2,
            'explanation' => 'Upload your PHP, HTML, CSS and SQL files (zipped if there are several) plus screenshots as evidence of your work.',
            'settings' => [
                'allowed_types' => implode(',', $fileTypes),
                'max_size' => 20,
                'max_files' => 3,
            ],
        ]);
    }

    private function upsertAssignmentQuestion(Assessment $assessment, string $type, array $data): void
    {
        $data += ['assessment_id' => $assessment->id, 'question_type' => $type];

        $question = Question::query()
            ->where('assessment_id', $assessment->id)
            ->where('question_type', $type)
            ->first();

        $question ? $question->update($data) : Question::create($data);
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
