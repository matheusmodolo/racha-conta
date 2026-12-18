<?php

use App\Actions\Expenses\Splits\PercentageSplit;
use App\Exceptions\InvalidSplitException;

test('divide pelos percentuais quando não há sobra', function () {

    $shares = (new PercentageSplit)->split(totalCents: 20000, payerId: 2, ownerId: 9, basisPointsByUser: [2 => 5000, 3 => 2500, 5 => 2500]);

    expect($shares)->toBe([2 => 10000, 3 => 5000, 5 => 5000]);
});

test('sobra de centavo vai para o pagador', function () {

    $shares = (new PercentageSplit)->split(totalCents: 1001, payerId: 3, ownerId: 2, basisPointsByUser: [2 => 5000, 3 => 5000]);

    expect($shares)->toBe([2 => 500, 3 => 501]);
});

test('recusa percentuais que somam menos de 100%', function () {

    expect(fn () => (new PercentageSplit)->split(totalCents: 1000, payerId: 1, ownerId: 2, basisPointsByUser: [2 => 3333, 4 => 3333, 6 => 3333]))
        ->toThrow(InvalidSplitException::class, 'Os percentuais somam 9999 pontos-base, esperado 10000.');

});

test('recusa percentuais que somam mais de 100%', function () {

    expect(fn () => (new PercentageSplit)->split(totalCents: 1000, payerId: 1, ownerId: 2, basisPointsByUser: [2 => 5000, 4 => 5001]))
        ->toThrow(InvalidSplitException::class, 'Os percentuais somam 10001 pontos-base, esperado 10000.');
});

test('recusa lista vazia', function () {

    expect(fn () => (new PercentageSplit)->split(totalCents: 1000, payerId: 1, ownerId: 2, basisPointsByUser: []))
        ->toThrow(InvalidSplitException::class);
});
