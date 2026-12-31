<?php

namespace App\Policies;

use App\Models\User;

class OurBlogPolicy
{
    public function before(User $user): ?bool
    {
        return $user->is_admin ? true : null;
    }
}
