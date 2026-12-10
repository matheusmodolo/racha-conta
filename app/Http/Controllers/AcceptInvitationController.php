<?php

namespace App\Http\Controllers;

use App\Actions\Groups\AcceptInvitationAction;
use App\Http\Resources\GroupResource;
use App\Models\GroupInvitation;
use Illuminate\Http\Request;

class AcceptInvitationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, GroupInvitation $invitation, AcceptInvitationAction $accept): GroupResource
    {
        $grupo = $accept->execute($invitation, $request->user());

        return new GroupResource($grupo->load('members'));
    }
}
