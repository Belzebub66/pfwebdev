<?php

namespace App\Policies;

use App\Models\Meta;
use App\Models\User;

class AbonoMetaPolicy
{
    public function create(User $user, Meta $meta): bool
    {
        return (int) $meta->user_id === (int) $user->id;
    }
}
