<?php

namespace App\Actions\Groups;

use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateGroupAction
{
    public function execute(User $owner, string $name): Group
    {
        return DB::transaction(function () use ($owner, $name) {
            $group = Group::create([
                'owner_id' => $owner->id,
                'name' => $name,
            ]);

            $group->members()->attach($owner);

            return $group;
        });
    }
}
