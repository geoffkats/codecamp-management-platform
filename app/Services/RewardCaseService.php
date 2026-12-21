<?php

namespace App\Services;

use App\Models\RewardCase;
use App\Models\User;
use App\Models\UserPoint;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class RewardCaseService
{
    public const THANKS_SOURCE = 'thanks-good-student';

    public function grant(User $user, string $source = self::THANKS_SOURCE): RewardCase
    {
        $case = RewardCase::query()->firstOrCreate(
            ['user_id' => $user->id, 'source' => $source],
            ['status' => 'sealed']
        );

        if ($case->wasRecentlyCreated) {
            app(NotificationService::class)->notify(
                $user,
                'A case is waiting',
                'Thank you for being a good student. Here is a Code Academy case. Open it on your dashboard.',
                'info',
                ['action_url' => route('dashboard')]
            );
        }

        return $case;
    }

    public function open(RewardCase $case): RewardCase
    {
        if ($case->isOpen()) {
            return $case;
        }

        return DB::transaction(function () use ($case) {
            $case->refresh();
            $case->load('user.points');
            if ($case->isOpen()) {
                return $case;
            }

            $reward = $this->roll($case->user);
            $case->fill([
                'status' => 'opened',
                'reward_type' => $reward['type'],
                'xp_amount' => $reward['xp'],
                'multiplier' => $reward['multiplier'],
                'message' => $reward['message'],
                'opened_at' => now(),
            ])->save();

            if ($reward['xp'] > 0) {
                app(PointsService::class)->awardXp($case->user, $reward['xp'], true, false);
            }

            if ($reward['multiplier']) {
                $points = UserPoint::query()->firstOrCreate(['user_id' => $case->user_id]);
                $points->forceFill([
                    'xp_multiplier' => $reward['multiplier'],
                    'multiplier_expires_at' => now()->addHours($reward['hours']),
                    'multiplier_reason' => 'Code Academy case',
                ])->save();
            }

            return $case;
        });
    }

    /**
     * @return array{type: string, xp: int, multiplier: ?float, hours: int, message: string}
     */
    private function roll(User $user): array
    {
        $roll = random_int(1, 100);

        if ($roll <= 75) {
            $xp = Arr::random([40, 50, 60, 75, 80, 100, 120]);

            return [
                'type' => 'xp',
                'xp' => $xp,
                'multiplier' => null,
                'hours' => 0,
                'message' => "You found {$xp} XP. Finish a lesson today and the next case of the climb is yours.",
            ];
        }

        if ($roll <= 88) {
            $points = $user->points;
            $alreadyBoosted = $points
                && (float) $points->xp_multiplier > 1.25
                && $points->multiplier_expires_at
                && $points->multiplier_expires_at->isFuture();

            if ($alreadyBoosted) {
                return [
                    'type' => 'xp',
                    'xp' => 80,
                    'multiplier' => null,
                    'hours' => 0,
                    'message' => 'You already have a boost running, so this case paid 80 XP instead.',
                ];
            }

            return [
                'type' => 'multiplier',
                'xp' => 25,
                'multiplier' => 1.25,
                'hours' => 24,
                'message' => '1.25x XP for the next 24 hours, plus 25 XP now. Finish a lesson while the boost is on.',
            ];
        }

        return [
            'type' => 'advice',
            'xp' => 20,
            'multiplier' => null,
            'hours' => 0,
            'message' => Arr::random($this->advice()).' Plus 20 XP for showing up.',
        ];
    }

    /**
     * @return list<string>
     */
    private function advice(): array
    {
        return [
            'Finish one lesson before you leave class. That is the fastest way onto the board.',
            'Read a quiz question twice, then answer. A pass is worth more than a rush.',
            'Come back tomorrow. A streak beats one huge day.',
            'The weekly board starts over. A strong Monday can put you on the podium.',
            'Do the practice in the lesson, not only the quiz. The quiz gets easier after that.',
            'When you miss a question, open the explanation. That is how the next one is won.',
            'All Time is the long race. This Week is the one you can still win by Friday.',
            'Do today\'s work before you chase an old course. This week only counts what you do now.',
        ];
    }
}
