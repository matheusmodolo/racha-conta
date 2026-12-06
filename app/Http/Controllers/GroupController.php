<?php

namespace App\Http\Controllers;

use App\Actions\Groups\CreateGroupAction;
use App\Http\Requests\Groups\StoreGroupRequest;
use App\Http\Resources\GroupResource;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $grupos = $request->user()->groups()
            ->withCount('members')->latest()->get();

        return GroupResource::collection($grupos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGroupRequest $request, CreateGroupAction $createGroup): GroupResource
    {
        $grupo = $createGroup->execute($request->user(), $request->validated('name'));

        return new GroupResource($grupo);
    }

    /**
     * Display the specified resource.
     */
    public function show(Group $group)
    {
        Gate::authorize('view', $group);

        return new GroupResource($group->load('members'));
    }
}
