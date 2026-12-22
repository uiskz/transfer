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
        $this->assertSame([], $trip->additionalServices);
    }

    public function testAdditionalServicesAreUniqueList(): void
    {
        $trip = $this->tripWith(['a' => '291', 'b' => '274', 'c' => '291']);

        $this->assertSame(['291', '274'], $trip->additionalServices);
    }

    public function testAdditionalServiceIdsMustBeNonEmptyStrings(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->tripWith(['291', '']);
    }

    /**
     * A trip stored before the services were added (a serialized reservation) reads as having none.
     */
    public function testTripSerializedWithoutServicesHasNone(): void
    {
        $serialized = str_replace('s:18:"additionalServices";a:0:{}', '', serialize(Fixtures::trip()));
        $serialized = preg_replace_callback('/O:(\d+):"([^"]+)":(\d+):/', static fn(array $m): string => $m[2] === TransferTrip::class
            ? 'O:' . $m[1] . ':"' . $m[2] . '":' . ((int) $m[3] - 1) . ':' : $m[0], $serialized, 1);

        $trip = unserialize($serialized);

        $this->assertInstanceOf(TransferTrip::class, $trip);
        $this->assertSame([], $trip->additionalServices);
    }

    private function tripWith(array $services): TransferTrip
    {
        return new TransferTrip(
            'price-1',
            new TripPoint(Fixtures::airport(), new DateTimeImmutable('2030-01-10 10:00')),
            new TripPoint(Fixtures::address()),
            [Fixtures::traveler()],
            additionalServices: $services,
        );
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