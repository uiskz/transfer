<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\Tests\Support\Fixtures;
use Uiskz\Transfer\TripPoint;

final class TripPointTest extends TestCase
{
    public function testPlaceOnly(): void
    {
        $point = new TripPoint(Fixtures::address());

        $this->assertNull($point->time);
        $this->assertNull($point->flightNumber);
        $this->assertNull($point->trainNumber);
    }

    public function testFlightAtAirport(): void
    {
        $point = new TripPoint(Fixtures::airport(), new DateTimeImmutable('2030-01-10 10:00'), 'KC 901', 'T1');

        $this->assertSame('KC 901', $point->flightNumber);
        $this->assertSame('T1', $point->terminal);
    }

    public function testTrainAtStation(): void
    {
        $point = new TripPoint(Fixtures::station(), trainNumber: '001Ц', carriage: '7');

        $this->assertSame('001Ц', $point->trainNumber);
        $this->assertSame('7', $point->carriage);
    }

    public function testFlightIsNotAllowedForAddress(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TripPoint(Fixtures::address(), flightNumber: 'KC 901');
    }

    public function testTrainIsNotAllowedForAirport(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TripPoint(Fixtures::airport(), trainNumber: '001Ц');
    }
}