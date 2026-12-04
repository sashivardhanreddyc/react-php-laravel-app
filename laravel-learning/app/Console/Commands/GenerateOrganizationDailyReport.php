<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

#[Signature('organization:daily-report')]
#[Description('Generate daily organization user summary report')]
class GenerateOrganizationDailyReport extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $reports = DB::table('organization_user')
            ->select(
                'organization_id',
                DB::raw('COUNT(*) as total_users'),
                DB::raw("
                    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END)
                    as active_users
                "),
                DB::raw("
                    SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END)
                    as inactive_users
                ")
            )
            ->groupBy('organization_id')
            ->get();

        foreach ($reports as $report) {
            Log::info('Daily Organization Report', [
                'organization_id' => $report->organization_id,
                'total_users' => $report->total_users,
                'active_users' => $report->active_users,
                'inactive_users' => $report->inactive_users,
            ]);
        }

        $this->info(
            "Daily organization report generated successfully."
        );

        $this->table(
            ['Organization ID', 'Total Users', 'Active Users', 'Inactive Users'],
            $reports->map(fn ($report) => [
                $report->organization_id,
                $report->total_users,
                $report->active_users,
                $report->inactive_users,
            ])->toArray()
        );

        return self::SUCCESS;
    }
}
