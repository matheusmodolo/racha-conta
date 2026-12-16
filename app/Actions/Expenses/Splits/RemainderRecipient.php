<?php

namespace App\Actions\Expenses\Splits;

class RemainderRecipient
{
    // pagador → dono → menor id
    public function choose(int $payerId, int $ownerId, array $participantIds): int
    {

        if (in_array($payerId, $participantIds, true)) {
            return $payerId;
        }

        if (in_array($ownerId, $participantIds, true)) {
            return $ownerId;
        }

        return min($participantIds);
    }
}
