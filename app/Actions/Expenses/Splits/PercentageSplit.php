<?php

namespace App\Actions\Expenses\Splits;

use App\Exceptions\InvalidSplitException;

class PercentageSplit
{
    /**
     * Create a new class instance.
     */
    public function split(int $totalCents, int $payerId, int $ownerId, array $basisPointsByUser): array
    {

        $sum = array_sum($basisPointsByUser);

        // Exige 100% exato; o front ajusta o último
        if ($sum !== 10000) {
            throw InvalidSplitException::percentagesMustSumTo100($sum);
        }

        $split = [];

        foreach ($basisPointsByUser as $userId => $bp) {
            $split[$userId] = intdiv($totalCents * $bp, 10000);
        }

        $remainder = $totalCents - array_sum($split);

        $recipient = (new RemainderRecipient)->choose($payerId, $ownerId, array_keys($basisPointsByUser));

        $split[$recipient] += $remainder;

        return $split;
    }
}
