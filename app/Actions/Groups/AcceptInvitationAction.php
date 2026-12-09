<?php

namespace App\Actions\Groups;

use App\Exceptions\InvitationExpiredException;
use App\Models\Group;
use App\Models\GroupInvitation;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

class AcceptInvitationAction
{
    public function execute(GroupInvitation $invitation, User $user): Group
    {
        if ($invitation->isExpired()) {
            throw new InvitationExpiredException;
        }

        try {
            // Só insere se ainda não for membro, aceitar de novo não duplica
            $invitation->group->members()->syncWithoutDetaching([$user->id]);
        } catch (UniqueConstraintViolationException) {
            // Aceite concorrente já inseriu, o unique barrou e o resultado é o mesmo
        }

        return $invitation->group;
    }
}
