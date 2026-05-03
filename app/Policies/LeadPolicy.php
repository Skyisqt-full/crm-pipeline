<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;

class LeadPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->active;
    }

    public function view(User $user, Lead $lead): bool
    {
        return $user->active && ($user->canManageAllRecords() || $user->owns($lead));
    }

    public function create(User $user): bool
    {
        return $user->active && ! $user->isReadOnly();
    }

    public function update(User $user, Lead $lead): bool
    {
        return $this->create($user) && ($user->canManageAllRecords() || $user->owns($lead));
    }

    public function delete(User $user, Lead $lead): bool
    {
        return $user->active && $user->canManageAllRecords();
    }

    public function convert(User $user, Lead $lead): bool
    {
        return $this->update($user, $lead);
    }
}
