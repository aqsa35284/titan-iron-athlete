<?php

namespace App\Policies;

use App\Models\LifestylePost;
use App\Models\User;

class LifestylePostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, LifestylePost $lifestylePost): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, LifestylePost $lifestylePost): bool
    {
        return $user->isAdmin();
    }
}
