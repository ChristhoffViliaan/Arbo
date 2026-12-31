<?php

namespace App\Policies;

use App\Models\User;

class ProductPolicy
{
    public function before(User $user): ?bool
    {
        return $user->is_admin ? true : null;
    }
}
