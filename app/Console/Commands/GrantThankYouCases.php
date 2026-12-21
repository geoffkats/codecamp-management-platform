<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\UserPoint;
use App\Services\RewardCaseService;
use App\Support\LevelSystem;
use Illuminate\Console\Command;

class GrantThankYouCases extends Command
{
    protected $signature = 'cases:grant-thanks';

    protected $description = 'Give a Code Academy case to legends and the current top 5';

    public function handle(RewardCaseService $cases): int
    {
        $ids = UserPoint::query()
            ->where('total_points', '>=', 10000)
            ->pluck('user_id');

        $top = UserPoint::query()
            ->where('total_points', '>', 0)
            ->whereHas('user', function ($query) {
                $query->where('is_active', true)
                    ->whereHas('roles', fn ($roles) => $roles->where('name', 'student'));
            })
            ->orderByDesc('total_points')
            ->limit(5)
            ->pluck('user_id');

        $granted = 0;

        User::query()
            ->with('points')
            ->whereIn('id', $ids->merge($top)->unique()->values())
            ->each(function (User $user) use ($cases, &$granted) {
                $points = $user->points?->total_points ?? 0;
                if ($points <= 0 && ! LevelSystem::isLegend($points)) {
                    return;
                }

                $case = $cases->grant($user);
                if ($case->wasRecentlyCreated) {
                    $granted++;
                }
            });

        $this->info("New cases sent: {$granted}.");

        return self::SUCCESS;
    }
}
