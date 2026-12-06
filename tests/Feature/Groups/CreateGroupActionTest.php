<?php

use App\Actions\Groups\CreateGroupAction;
use App\Models\User;

test('cria o grupo com o criador como dono e único membro', function () {
    $dono = User::factory()->create();
    // app() pede a instância ao container do Laravel, que é o mesmo
    // mecanismo que injeta a Action no controller
    $grupo = app(CreateGroupAction::class)->execute($dono, 'Viagem');

    expect($grupo)->name->toBe('Viagem')->owner_id->toBe($dono->id);

    expect($grupo->members()->whereKey($dono->id)->exists())->toBeTrue();
    expect($grupo->members()->count())->toBe(1);
});
