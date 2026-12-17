<?php

use App\Actions\Expenses\Splits\EqualSplit;

test('divide igualmente quando não há sobra', function () {

    $shares = (new EqualSplit)->split(totalCents: 3000, payerId: 2, ownerId: 9, participantIds: [9, 2, 5]);

    expect($shares)->toBe([9 => 1000, 2 => 1000, 5 => 1000]);
});

test('sobra de centavo vai para o pagador', function () {

    $shares = (new EqualSplit)->split(totalCents: 1000, payerId: 5, ownerId: 9, participantIds: [9, 2, 5]);

    expect($shares)->toBe([9 => 333, 2 => 333, 5 => 334]);
});

test('quando o pagador fica de fora e dono participa, sobra no dono', function () {

    $shares = (new EqualSplit)->split(totalCents: 1000, payerId: 1, ownerId: 9, participantIds: [9, 2, 5]);

    expect($shares)->toBe([9 => 334, 2 => 333, 5 => 333]);
});

test('sobra maior que um centavo vai inteira para o pagador', function () {

    $shares = (new EqualSplit)->split(totalCents: 5, payerId: 5, ownerId: 9, participantIds: [9, 2, 5]);

    expect($shares)->toBe([9 => 1, 2 => 1, 5 => 3]);
});

test('aceita partes zeradas quando o total é menor que o número de participantes', function () {

    $shares = (new EqualSplit)->split(totalCents: 2, payerId: 5, ownerId: 9, participantIds: [9, 2, 5]);

    expect($shares)->toBe([9 => 0, 2 => 0, 5 => 2]);
});

test('lança exceção sem participantes', function () {

    expect(fn () => (new EqualSplit)->split(totalCents: 1000, payerId: 1, ownerId: 2, participantIds: []))
        ->toThrow(InvalidArgumentException::class);
});

test('lança exceção com participantes duplicados', function () {

    expect(fn () => (new EqualSplit)->split(totalCents: 1000, payerId: 1, ownerId: 2, participantIds: [9, 2, 5, 9]))
        ->toThrow(InvalidArgumentException::class);
});
