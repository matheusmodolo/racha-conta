<?php

namespace App\Actions\Expenses\Splits;

use InvalidArgumentException;

class EqualSplit
{
    public function split(int $totalCents, int $payerId, int $ownerId, array $participantIds): array
    {
        if (empty($participantIds)) {
            throw new InvalidArgumentException('Requer ao menos um participante.');
        }

        $count = count($participantIds);

        if (count(array_unique($participantIds)) !== $count) {
            throw new InvalidArgumentException('Ids de participantes duplicados.');
        }

        $baseShare = intdiv($totalCents, $count);

        $remainder = $totalCents % $count;

        $split = array_fill_keys($participantIds, $baseShare);

        $recipient = (new RemainderRecipient)->choose($payerId, $ownerId, $participantIds);

        $split[$recipient] += $remainder;

        return $split;
    }
}
