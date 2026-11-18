<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\Vehicle;

final class VehicleTest extends TestCase
{
    public function testDefaults(): void
    {
        $vehicle = new Vehicle('Economy');

        $this->assertSame([], $vehicle->models);
        $this->assertNull($vehicle->capacity);
        $this->assertNull($vehicle->luggage);
        $this->assertNull($vehicle->imageUrl);
    }

    public function testFull(): void
    {
        $vehicle = new Vehicle('Minivan', ['Hyundai Staria'], 6, 6, 'https://example1.com/staria.png');

        $this->assertSame(['Hyundai Staria'], $vehicle->models);
        $this->assertSame(6, $vehicle->capacity);
        $this->assertSame('https://example1.com/staria.png', $vehicle->imageUrl);
    }

    public function testCapacityMustBePositive(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Vehicle('Economy', capacity: 0);
    }
}