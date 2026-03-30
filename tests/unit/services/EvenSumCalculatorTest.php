<?php

declare(strict_types=1);

namespace tests\unit\services;

use app\dto\SumEventRequest;
use app\services\EvenSumCalculator;
use PHPUnit\Framework\TestCase;

final class EvenSumCalculatorTest extends TestCase
{
    private EvenSumCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new EvenSumCalculator();
    }

    public function testMixedNumbers(): void
    {
        $request = new SumEventRequest([1, 2, 3, 4, 5, 6]);
        self::assertSame(12, $this->calculator->calculate($request)); // 2+4+6
    }

    public function testOnlyOddNumbers(): void
    {
        $request = new SumEventRequest([1, 3, 5, 7]);
        self::assertSame(0, $this->calculator->calculate($request));
    }

    public function testOnlyEvenNumbers(): void
    {
        $request = new SumEventRequest([2, 4, 6, 8]);
        self::assertSame(20, $this->calculator->calculate($request));
    }

    public function testEmptyArray(): void
    {
        $request = new SumEventRequest([]);
        self::assertSame(0, $this->calculator->calculate($request));
    }

    public function testNegativeNumbers(): void
    {
        $request = new SumEventRequest([-4, -3, -2, -1]);
        self::assertSame(-6, $this->calculator->calculate($request)); // -4+-2
    }

    public function testZero(): void
    {
        $request = new SumEventRequest([0, 1, 3]);
        self::assertSame(0, $this->calculator->calculate($request)); // 0 is even
    }
}
