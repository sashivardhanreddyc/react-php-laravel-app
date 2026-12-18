<?php

namespace App\Console\Commands;

use App\Models\OrganizationUser;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('organization-users:deactivate-inactive')]
#[Description('Deactivate organization users who have been inactive for more than 90 days')]
class DeactivateInactiveOrganizationUsers extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $updated = OrganizationUser::where('status', 'active')
            ->where('updated_at', '<', now()->subDays(90))
            ->update([
                'status' => 'inactive',
            ]);

        $this->info(
            "{$updated} organization users deactivated successfully."
        );

        return self::SUCCESS;
    }
}
