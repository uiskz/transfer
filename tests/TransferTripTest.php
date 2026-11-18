<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\Tests\Support\Fixtures;
use Uiskz\Transfer\TransferTrip;
use Uiskz\Transfer\TripPoint;

final class TransferTripTest extends TestCase
{
    public function testValid(): void
    {
        $trip = Fixtures::trip('price-1', [Fixtures::traveler('Ivan'), Fixtures::traveler('Anna')]);

        $this->assertSame('price-1', $trip->optionId);
        $this->assertCount(2, $trip->travelers);
        $this->assertSame('Ivan Ivanov', $trip->signText);
        $this->assertSame('', $trip->comment);
    }

    public function testTravelersBecomeList(): void
    {
        $trip = Fixtures::trip(travelers: ['a' => Fixtures::traveler('Ivan'), 'b' => Fixtures::traveler('Anna')]);

        $this->assertSame([0, 1], array_keys($trip->travelers));
    }

    public function testOptionIdIsRequired(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fixtures::trip(optionId: '');
    }

    public function testPickupTimeIsRequired(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TransferTrip('price-1', new TripPoint(Fixtures::airport()), new TripPoint(Fixtures::address()), [Fixtures::traveler()]);
    }

    public function testAtLeastOneTraveler(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fixtures::trip(travelers: []);
    }

    public function testTravelersMustBeTravelerObjects(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TransferTrip(
            'price-1',
            new TripPoint(Fixtures::airport(), new DateTimeImmutable('2030-01-10 10:00')),
            new TripPoint(Fixtures::address()),
            [['name' => 'Ivan Ivanov', 'phone' => '+77010000000']],
        );
    }
}