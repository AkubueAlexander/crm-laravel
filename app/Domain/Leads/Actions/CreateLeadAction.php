<?php

namespace App\Domain\Leads\Actions;

use App\Domain\Leads\LeadRules;
use App\Domain\Leads\Scoring\LeadScoring;
use App\Jobs\EnrollForTriggerJob;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

final class CreateLeadAction
{
    /** @param array<string, mixed> $data see LeadRules::store() for the accepted shape */
    public function execute(User $actor, array $data): Lead
    {
        Gate::forUser($actor)->authorize('leads.create');

        $data = Validator::make($data, LeadRules::store((int) $actor->tenant_id))->validate();

        $data['status'] ??= 'new';

        $lead = Lead::create($data);


        EnrollForTriggerJob::fire((int) $lead->tenant_id, 'lead_created', null, (int) $lead->id);


        LeadScoring::applyTo($lead);

        return $lead;
    }
}
