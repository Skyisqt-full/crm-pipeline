<?php

namespace App\Policies;

use App\Models\Deal;
use App\Models\User;

class DealPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->active;
    }

    public function view(User $user, Deal $deal): bool
    {
        return $user->active && ($user->canManageAllRecords() || $user->owns($deal));
    }

    public function create(User $user): bool
    {
        return $user->active && ! $user->isReadOnly();
    }

    public function update(User $user, Deal $deal): bool
    {
        return $this->create($user) && ($user->canManageAllRecords() || $user->owns($deal));
    }

    public function moveStage(User $user, Deal $deal): bool
    {
        return $this->update($user, $deal);
    }

    public function delete(User $user, Deal $deal): bool
    {
        return $user->active && $user->canManageAllRecords();
    }
}
