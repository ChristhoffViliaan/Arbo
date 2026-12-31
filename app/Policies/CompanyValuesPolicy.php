<?php

namespace App\Policies;

use App\Models\User;

class CompanyValuesPolicy
{
    public function before(User $user): ?bool
    {
        return $user->is_admin ? true : null;
    }
}
