<?php

use App\Actions\Groups\CreateGroupAction;
use App\Models\Group;
use App\Models\User;

test('cria o grupo e retorna 201', function () {

    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->postJson('/api/groups', [
        'name' => 'Viagem',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'Viagem')
        ->assertJsonPath('data.owner_id', $user->id);

    $this->assertDatabaseCount('groups', 1);
});

test('sem name retorna 422', function () {

    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->postJson('/api/groups', [
        'name' => '',
    ]);
    $response->assertUnprocessable()->assertJsonValidationErrors('name');

    $this->assertDatabaseCount('groups', 0);
});

test('enviar owner_id de outro usuário é ignorado e o dono continua sendo quem está logado', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $user2 = User::factory()->create();

    $response = $this->postJson('/api/groups', [
        'name' => 'Viagem',
        'owner_id' => $user2->id,
    ]);

    $this->assertDatabaseCount('groups', 1);
    $grupo = Group::where('name', 'Viagem')->sole();
    expect($grupo->owner_id)->toBe($user->id);

    $response->assertCreated()
        ->assertJsonPath('data.owner_id', $user->id);

});

test('criar sem login retorna 401', function () {

    $response = $this->postJson('/api/groups', [
        'name' => 'Viagem',
    ]);

    $this->assertDatabaseCount('groups', 0);

    $response->assertUnauthorized();
});

test('retorna só os grupos do usuário', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $meuGrupo = app(CreateGroupAction::class)->execute($user, 'Viagem');
    $convidado = Group::factory()->create();
    $convidado->members()->attach($user);
    Group::factory(5)->create();

    $response = $this->getJson('/api/groups');

    $response->assertOk()->assertJsonCount(2, 'data');

    expect(collect($response->json('data'))->pluck('id')->all())
        ->toEqualCanonicalizing([$meuGrupo->id, $convidado->id]);

});

test('index sem login retorna 401', function () {

    $response = $this->getJson('/api/groups');

    $response->assertUnauthorized();
});

test('membro vê o grupo com todos os membros', function () {
    $user = User::factory()->create();
    $outroMembro = User::factory()->create();
    $this->actingAs($user);

    // Dois membros para provar que vem a lista toda, não só quem está logado
    $grupo = app(CreateGroupAction::class)->execute($user, 'Viagem');
    $grupo->members()->attach($outroMembro);

    $response = $this->getJson("/api/groups/{$grupo->id}");

    $response->assertOk()
        ->assertJsonPath('data.id', $grupo->id)
        ->assertJsonCount(2, 'data.members');

    expect(collect($response->json('data.members'))->pluck('id')->all())
        ->toEqualCanonicalizing([$user->id, $outroMembro->id]);
});

test('não membro recebe 403 ao ver grupo alheio', function () {
    $dono = User::factory()->create();
    $intruso = User::factory()->create();

    // Grupo real, com membro, só que o intruso não faz parte
    $grupo = app(CreateGroupAction::class)->execute($dono, 'Viagem');

    $this->actingAs($intruso)
        ->getJson("/api/groups/{$grupo->id}")
        ->assertForbidden();
});

test('grupo inexistente retorna 404', function () {
    $this->actingAs(User::factory()->create())
        ->getJson('/api/groups/999999')
        ->assertNotFound();
});

test('id não numérico retorna 404', function () {
    $this->actingAs(User::factory()->create())
        ->getJson('/api/groups/abc')
        ->assertNotFound();
});

test('show sem login retorna 401', function () {
    $grupo = Group::factory()->create();

    $this->getJson("/api/groups/{$grupo->id}")
        ->assertUnauthorized();
});
