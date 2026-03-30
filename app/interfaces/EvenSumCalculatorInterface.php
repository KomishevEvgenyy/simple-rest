<?php

declare(strict_types=1);

namespace app\interfaces;

use app\dto\SumEventRequest;

interface EvenSumCalculatorInterface
{
    public function calculate(SumEventRequest $request): int;
}
