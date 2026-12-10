<?php

namespace App\Http\Controllers;

use App\Actions\Groups\InviteMemberAction;
use App\Http\Resources\GroupInvitationResource;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GroupInvitationController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Group $group, InviteMemberAction $invite): GroupInvitationResource
    {
        Gate::authorize('invite', $group);

        $convite = $invite->execute($group, $request->user());

        return new GroupInvitationResource($convite);
    }
}
