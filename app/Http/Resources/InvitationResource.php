<?php

namespace App\Http\Resources;

use App\Domain\Users\RoleCatalog;
use App\Models\UserInvitation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Represents a pending invitation as seen by an administrator.
 *
 * Only explicitly whitelisted fields are exposed.
 * The invitation token and its hash are never returned.
 *
 * @mixin UserInvitation
 */
class InvitationResource extends JsonResource
{
    /**
     * Transform the invitation into an API response.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'role' => $this->role,
            'role_label' => RoleCatalog::label($this->role),
            'invited_by_name' => $this->inviter?->name,
            'expires_at' => $this->expires_at?->toIso8601String(),
            'expired' => $this->expires_at?->isPast() ?? false,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
