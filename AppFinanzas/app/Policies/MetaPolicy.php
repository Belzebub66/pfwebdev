<?php

namespace App\Policies;

use App\Models\Meta;
use App\Models\User;

class MetaPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Meta $meta): bool
    {
        return (int) $meta->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Meta $meta): bool
    {
        return $this->view($user, $meta);
    }

    public function delete(User $user, Meta $meta): bool
    {
        return $this->view($user, $meta);
    }
}
