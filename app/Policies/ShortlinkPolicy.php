<?php

namespace App\Policies;

use App\Models\Shortlink;
use App\Models\User;

class ShortlinkPolicy
{
    public function view(User $user, Shortlink $shortlink): bool
    {
        return $user->id === $shortlink->user_id;
    }

    public function update(User $user, Shortlink $shortlink): bool
    {
        return $user->id === $shortlink->user_id;
    }

    public function delete(User $user, Shortlink $shortlink): bool
    {
        return $user->id === $shortlink->user_id;
    }
}
