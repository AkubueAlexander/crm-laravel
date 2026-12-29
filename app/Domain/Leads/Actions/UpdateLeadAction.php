<?php

namespace App\Domain\Leads\Actions;

use App\Domain\Leads\LeadRules;
use App\Domain\Leads\Scoring\LeadScoring;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

final class UpdateLeadAction
{
    /** @param array<string, mixed> $data see LeadRules::update() for the accepted shape */
    public function execute(User $actor, Lead $lead, array $data): Lead
    {
        Gate::forUser($actor)->authorize('leads.update');


        $data = Validator::make($data, LeadRules::update((int) $actor->tenant_id))->validate();

        $lead->update($data);

        LeadScoring::applyTo($lead);

        return $lead;
    }
}
