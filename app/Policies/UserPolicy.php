<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /** Hanya admin yang boleh mengelola user. */
    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }
}
