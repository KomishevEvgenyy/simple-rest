<?php

declare(strict_types=1);

namespace app\services;

use app\dto\SumEventRequest;
use app\interfaces\EvenSumCalculatorInterface;

final class EvenSumCalculator implements EvenSumCalculatorInterface
{
    public function calculate(SumEventRequest $request): int
    {
        return array_sum(
            array_filter($request->numbers, static fn(int $n): bool => $n % 2 === 0)
        );
    }
}
