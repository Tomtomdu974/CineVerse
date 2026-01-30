<?php

namespace App\Tests;

use App\Service\RatingCalculator;
use PHPUnit\Framework\TestCase;

class RatingCalculatorTest extends TestCase
{
    public function testAverageIsCalculatedCorrectly(): void
    {
        $calculator = new RatingCalculator();

        $ratings = [4, 5, 3];

        $average = $calculator->average($ratings);

        $this->assertSame(4.0, $average);
    }

    public function testAverageWithDecimals(): void
    {
        $calculator = new RatingCalculator();

        $ratings = [4.5, 3.5];

        $average = $calculator->average($ratings);

        $this->assertSame(4.0, $average);
    }

    public function testExceptionIsThrownWhenRatingsAreEmpty(): void
    {
        $calculator = new RatingCalculator();

        $this->expectException(\InvalidArgumentException::class);

        $calculator->average([]);
    }
}
