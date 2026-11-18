<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\Tests\Support\Fixtures;
use Uiskz\Transfer\TransferCreateReservationParams;

final class TransferCreateReservationParamsTest extends TestCase
{
    public function testFillsParentFields(): void
    {
        $contacts = Fixtures::contacts();
        $option = Fixtures::option();
        $trip = Fixtures::trip();

        $params = new TransferCreateReservationParams('search-1', $contacts, $option, $trip);

        $this->assertSame('search-1', $params->searchId);
        $this->assertSame($contacts, $params->contacts);
        $this->assertSame($option, $params->option);
        $this->assertSame([$trip], $params->trips);
        $this->assertSame($trip->travelers, $params->passengers);
        $this->assertSame([], $params->remarks);
    }

    public function testSameTravelerInRoundTripIsCountedOnce(): void
    {
        $ivan = Fixtures::traveler('Ivan');

        $params = new TransferCreateReservationParams(
            'search-1',
            Fixtures::contacts(),
            Fixtures::option(),
            Fixtures::trip('there', [$ivan]),
            Fixtures::trip('back', [$ivan]),
        );

        $this->assertCount(2, $params->trips);
        $this->assertSame([$ivan], $params->passengers);
    }

    public function testDifferentTravelersAreAllKept(): void
    {
        $ivan = Fixtures::traveler('Ivan');
        $anna = Fixtures::traveler('Anna');

        $params = new TransferCreateReservationParams(
            'search-1',
            Fixtures::contacts(),
            Fixtures::option(),
            Fixtures::trip('there', [$ivan]),
            Fixtures::trip('back', [$ivan, $anna]),
        );

        $this->assertSame([$ivan, $anna], $params->passengers);
    }

    public function testSearchIdIsRequired(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TransferCreateReservationParams(' ', Fixtures::contacts(), Fixtures::option(), Fixtures::trip());
    }

    public function testAtLeastOneTrip(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TransferCreateReservationParams('search-1', Fixtures::contacts(), Fixtures::option());
    }
}