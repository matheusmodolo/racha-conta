<?php

use App\Models\Group;
use App\Models\User;

test('membro pode ver o grupo', function () {
    $grupo = Group::factory()->create();
    $membro = User::factory()->create();
    $grupo->members()->attach($membro);

    expect($membro->can('view', $grupo))->toBeTrue();
});

test('não membro não pode ver o grupo', function () {
    $grupo = Group::factory()->create();
    $nao_membro = User::factory()->create();

    expect($nao_membro->can('view', $grupo))->toBeFalse();
});

test('o dono que não é membro não pode ver', function () {
    $grupo = Group::factory()->create();
    $dono = $grupo->owner;

    expect($dono->can('view', $grupo))->toBeFalse();
});
