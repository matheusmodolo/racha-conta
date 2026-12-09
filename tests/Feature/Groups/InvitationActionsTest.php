<?php

use App\Actions\Groups\AcceptInvitationAction;
use App\Actions\Groups\InviteMemberAction;
use App\Exceptions\InvitationExpiredException;
use App\Models\Group;
use App\Models\GroupInvitation;
use App\Models\User;

test('gera token de 40 caracteres que expira em 7 dias', function () {

    $grupo = Group::factory()->create();
    $this->freezeSecond();
    $convite = app(InviteMemberAction::class)->execute($grupo, $grupo->owner);

    expect($convite->token)->toHaveLength(40)
        ->and($convite->expires_at->equalTo(now()->addDays(7)))->toBeTrue();
});

test('convite valido adiciona o membro', function () {
    $grupo = Group::factory()->create();
    $convidado = User::factory()->create();

    $convite = app(InviteMemberAction::class)->execute($grupo, $grupo->owner);
    expect($convite->isExpired())->toBeFalse();

    $grupoRetornado = app(AcceptInvitationAction::class)->execute($convite, $convidado);
    expect($grupoRetornado->id)->toBe($grupo->id);

    expect($grupo->members()->whereKey($convidado->id)->exists())->toBeTrue();
    expect($grupo->members()->count())->toBe(1);

});

test('convite expirado lança exceção e não adiciona', function () {
    $convidado = User::factory()->create();
    $convite = GroupInvitation::factory()->expired()->create();

    expect(fn () => app(AcceptInvitationAction::class)->execute($convite, $convidado))
        ->toThrow(InvitationExpiredException::class);

    $this->assertDatabaseMissing('group_members', [
        'group_id' => $convite->group_id,
        'user_id' => $convidado->id,
    ]);
});

test('convite que expira exatamente agora é recusado', function () {
    $convidado = User::factory()->create();
    $convite = GroupInvitation::factory()->create();

    $this->travelTo($convite->expires_at);

    expect(fn () => app(AcceptInvitationAction::class)->execute($convite, $convidado))
        ->toThrow(InvitationExpiredException::class);

    $this->assertDatabaseMissing('group_members', [
        'group_id' => $convite->group_id,
        'user_id' => $convidado->id,
    ]);
});

test('aceitar duas vezes não duplica', function () {
    $grupo = Group::factory()->create();
    $convidado = User::factory()->create();

    $convite = app(InviteMemberAction::class)->execute($grupo, $grupo->owner);

    app(AcceptInvitationAction::class)->execute($convite, $convidado);
    app(AcceptInvitationAction::class)->execute($convite, $convidado);

    expect($grupo->members()->count())->toBe(1);
});

test('dois usuários diferentes aceitam o mesmo link', function () {
    $grupo = Group::factory()->create();
    $convidado = User::factory()->create();
    $convidado2 = User::factory()->create();

    $convite = app(InviteMemberAction::class)->execute($grupo, $grupo->owner);

    app(AcceptInvitationAction::class)->execute($convite, $convidado);
    app(AcceptInvitationAction::class)->execute($convite, $convidado2);

    expect($grupo->members()->whereKey($convidado->id)->exists())->toBeTrue();
    expect($grupo->members()->whereKey($convidado2->id)->exists())->toBeTrue();
    expect($grupo->members()->count())->toBe(2);
});
