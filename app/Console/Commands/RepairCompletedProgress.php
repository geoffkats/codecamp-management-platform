<?php

namespace App\Console\Commands;

use App\Services\Reports\StudentProgressReportService;
use Illuminate\Console\Command;

class RepairCompletedProgress extends Command
{
    protected $signature = 'progress:repair-completed';

    protected $description = 'Rewrite enrollment progress when every lesson is done but the stored percentage is still low';

    public function handle(StudentProgressReportService $reports): int
    {
        $repaired = $reports->repairCompletedEnrollments();

        $this->info("Repaired {$repaired} finished enrollments.");

        return self::SUCCESS;
    }
}
