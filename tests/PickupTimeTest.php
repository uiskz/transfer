<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\PickupTimeCheck;

final class PickupTimeTest extends TestCase
{
    public function testAcceptable(): void
    {
        $check = PickupTimeCheck::acceptable();

        $this->assertTrue($check->acceptable);
        $this->assertNull($check->message);
        $this->assertNull($check->recommended);
    }

    public function testAcceptableWithWarning(): void
    {
        $check = PickupTimeCheck::acceptable('Delivery in time is not guaranteed');

        $this->assertTrue($check->acceptable);
        $this->assertSame('Delivery in time is not guaranteed', $check->message);
        $this->assertNull($check->recommended);
    }

    public function testRejected(): void
    {
        $time = new DateTimeImmutable('2030-01-10 08:30');

        $check = PickupTimeCheck::rejected('Too late for the flight', $time);

        $this->assertFalse($check->acceptable);
        $this->assertSame('Too late for the flight', $check->message);
        $this->assertSame($time, $check->recommended);
    }

    public function testRejectedWithoutDetails(): void
    {
        $check = PickupTimeCheck::rejected();

        $this->assertFalse($check->acceptable);
        $this->assertNull($check->message);
    }

    public function testRecommendedTimeOnlyForRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PickupTimeCheck(true, recommended: new DateTimeImmutable());
    }
}