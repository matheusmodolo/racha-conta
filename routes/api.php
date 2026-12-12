<?php

use App\Http\Controllers\AcceptInvitationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupInvitationController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response(['status' => 'ok']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', LogoutController::class);
    Route::get('/user', fn (Request $request) => new UserResource($request->user()));

    Route::apiResource('groups', GroupController::class)->only(['index', 'store', 'show'])->whereNumber('group');

    Route::post('/groups/{group}/invitations', [GroupInvitationController::class, 'store'])
        ->whereNumber('group');

    // Busca o convite pelo token, não pelo id
    Route::post('/invitations/{invitation:token}/accept', AcceptInvitationController::class);

});

Route::post('/register', RegisterController::class);
Route::post('/login', LoginController::class)->middleware('throttle:login');
