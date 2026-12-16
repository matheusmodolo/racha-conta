<?php

use App\Actions\Expenses\Splits\RemainderRecipient;

test('pagador tem prioridade sobre o dono quando os dois participam', function () {

    $recipient = (new RemainderRecipient)->choose(payerId: 5, ownerId: 9, participantIds: [9, 2, 5]);

    expect($recipient)->toBe(5);
});

test('dono tem prioridade quando o pagador não participa', function () {
    $recipient = (new RemainderRecipient)->choose(payerId: 4, ownerId: 9, participantIds: [9, 2, 5]);

    expect($recipient)->toBe(9);
});

test('quando nem pagador nem dono participam, escolhe o de menor id', function () {
    $recipient = (new RemainderRecipient)->choose(payerId: 4, ownerId: 8, participantIds: [9, 2, 5]);

    expect($recipient)->toBe(2);
});
