<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Domain\Marketing\Automations\AutomationEnroller;
use App\Domain\Tenant\TenantContext;
use App\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Throwable;


class EnrollForTriggerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $tenantId,
        public readonly string $trigger,
        public readonly ?int $contactId = null,
        public readonly ?int $leadId = null,
    ) {
    }


    public static function fire(int $tenantId, string $trigger, ?int $contactId, ?int $leadId): void
    {
        try {
            if (! AutomationEnroller::hasActiveFor($tenantId, $trigger)) {
                return;
            }

            self::dispatch($tenantId, $trigger, $contactId, $leadId)->afterCommit();
        } catch (Throwable $e) {
            report($e);
        }
    }

    public function handle(): void
    {
        $tenant = Tenant::query()->find($this->tenantId);
        if ($tenant === null) {
            return;
        }

        TenantContext::set($tenant);
        setPermissionsTeamId($tenant->id);

        try {
            AutomationEnroller::enrollForTrigger($this->tenantId, $this->trigger, $this->contactId, $this->leadId);
        } finally {
            TenantContext::clear();
        }
    }
}
