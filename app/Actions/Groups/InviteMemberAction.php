<?php

namespace App\Actions\Groups;

use App\Models\Group;
use App\Models\GroupInvitation;
use App\Models\User;
use Illuminate\Support\Str;

class InviteMemberAction
{
    public function execute(Group $group, User $inviter): GroupInvitation
    {
        return GroupInvitation::create([
            'group_id' => $group->id,
            'created_by' => $inviter->id,
            'token' => Str::random(40),
            'expires_at' => now()->addDays(config('groups.invitation_ttl_days')),
        ]);
    }
}
