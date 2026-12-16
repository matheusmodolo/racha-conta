<?php

namespace App\Exceptions;

use Exception;

class InvalidSplitException extends Exception
{
    public static function percentagesMustSumTo100(int $sum): self
    {
        return new self("Os percentuais somam {$sum} pontos-base, esperado 10000.");
    }

    public static function exactAmountsMustMatchTotal(int $sum, int $total): self
    {
        return new self("Os valores somam {$sum} centavos, esperado {$total}.");
    }
}
