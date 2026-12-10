<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;

class GroupPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Group $group): bool
    {
        // É membro?
        return $group->members()->whereKey($user->id)->exists();
    }

    // Se um dia só o dono puder convidar, alterar aqui
    public function invite(User $user, Group $group): bool
    {
        return $this->view($user, $group);
    }
}
