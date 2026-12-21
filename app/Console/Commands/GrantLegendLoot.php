<?php

namespace App\Console\Commands;

use App\Models\UserPoint;
use App\Services\BadgeAwardingService;
use App\Support\LevelSystem;
use Illuminate\Console\Command;

class GrantLegendLoot extends Command
{
    protected $signature = 'legend:grant-loot';

    protected $description = 'Give every level-101 student the Legend badge and the rest of the badge set';

    public function handle(BadgeAwardingService $badges): int
    {
        $count = 0;

        UserPoint::query()
            ->where('total_points', '>=', 10000)
            ->with('user')
            ->orderBy('id')
            ->chunkById(100, function ($rows) use ($badges, &$count) {
                foreach ($rows as $row) {
                    if (! $row->user || ! LevelSystem::isLegend($row->total_points)) {
                        continue;
                    }

                    $row->user->setRelation('points', $row);
                    $badges->grantLegendLoot($row->user);
                    $count++;
                }
            });

        $this->info("Opened legend loot for {$count} students.");

        return self::SUCCESS;
    }
}
