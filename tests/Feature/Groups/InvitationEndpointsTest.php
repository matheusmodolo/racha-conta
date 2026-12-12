<?php

use App\Actions\Groups\CreateGroupAction;
use App\Actions\Groups\InviteMemberAction;
use App\Models\Group;
use App\Models\GroupInvitation;
use App\Models\User;

test('membro gera convite e retorna 201 com o token gravado', function () {
    $user = User::factory()->create();
    $grupo = app(CreateGroupAction::class)->execute($user, 'Viagem');
    $this->actingAs($user);

    $response = $this->postJson("/api/groups/$grupo->id/invitations");

    $response->assertCreated()
        ->assertJsonStructure([
            'data' => [
                'token',
                'expires_at',
                'group_id',
            ],
        ]);

    $this->assertDatabaseHas('group_invitations', [
        'group_id' => $grupo->id,
        'created_by' => $user->id,
        'token' => $response->json('data.token'),
    ]);
});

test('não membro recebe 403 ao gerar convite e nada é gravado', function () {
    $user = User::factory()->create();
    $grupo = Group::factory()->create();
    $this->actingAs($user);

    $response = $this->postJson("/api/groups/$grupo->id/invitations");

    $response->assertForbidden();

    $this->assertDatabaseCount('group_invitations', 0);
});

test('gerar convite sem login retorna 401', function () {

    $grupo = Group::factory()->create();
    $this->actingAsGuest();

    $response = $this->postJson("/api/groups/$grupo->id/invitations");

    $response->assertUnauthorized();

    $this->assertDatabaseCount('group_invitations', 0);
});

test('gerar convite com id de grupo não numérico retorna 404', function () {
    $this->actingAs(User::factory()->create())
        ->postJson('/api/groups/abc/invitations')
        ->assertNotFound();
});

test('aceitar convite sem login retorna 401', function () {
    $convite = GroupInvitation::factory()->create();
    $this->actingAsGuest();

    $response = $this->postJson("/api/invitations/$convite->token/accept");
    $response->assertUnauthorized();
});

test('token inexistente retorna 404', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->postJson('/api/invitations/123/accept');
    $response->assertNotFound();
});

test('token expirado retorna 410 e não adiciona membro', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $convite = GroupInvitation::factory()->expired()->create();

    $response = $this->postJson("/api/invitations/$convite->token/accept");
    $response->assertGone();

    $this->assertDatabaseMissing('group_members', [
        'group_id' => $convite->group_id,
        'user_id' => $user->id,
    ]);
});

test('aceite válido retorna 200 e o grupo aparece na lista do convidado', function () {
    $dono = User::factory()->create();

    $grupo = app(CreateGroupAction::class)->execute($dono, 'Viagem');
    $convite = app(InviteMemberAction::class)->execute($grupo, $grupo->owner);

    $convidado = User::factory()->create();
    $this->actingAs($convidado);

    $response = $this->postJson("/api/invitations/$convite->token/accept");
    $response->assertOk()->assertJsonPath('data.id', $grupo->id);

    $response2 = $this->getJson('/api/groups');
    $response2->assertOk();

    expect(collect($response2->json('data'))->pluck('id')->all())
        ->toBe([$grupo->id]);

});
