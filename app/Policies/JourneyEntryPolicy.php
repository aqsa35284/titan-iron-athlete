<?php

namespace App\Policies;

use App\Models\JourneyEntry;
use App\Models\User;

class JourneyEntryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, JourneyEntry $journeyEntry): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, JourneyEntry $journeyEntry): bool
    {
        return $user->isAdmin();
    }
}
