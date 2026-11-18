<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\Tests\Support\Fixtures;
use Uiskz\Transfer\TransferReservation;
use Uiskz\Travel\Provider;
use Uiskz\Travel\Reservation;

final class TransferReservationTest extends TestCase
{
    public function testCreate(): void
    {
        $there = Fixtures::trip('there');
        $back = Fixtures::trip('back');

        $reservation = new TransferReservation(
            id: '123456',
            status: Reservation::STATUS_CREATED,
            total: 29000.0,
            currency: 'KZT',
            trips: [$there, $back],
            providerNumber: 'IW-777',
            providerStatus: '0',
            providerParams: ['transactions' => ['t-1', 't-2']],
        );

        $this->assertSame('123456', $reservation->id);
        $this->assertSame(Reservation::STATUS_CREATED, $reservation->status);
        $this->assertSame(29000.0, $reservation->total);
        $this->assertSame('KZT', $reservation->currency);
        $this->assertSame([$there, $back], $reservation->trips);
        $this->assertSame('IW-777', $reservation->providerNumber);
        $this->assertSame('0', $reservation->providerStatus);
        $this->assertFalse($reservation->isCancelled());
    }

    public function testDefaultsOfBaseReservation(): void
    {
        $reservation = $this->reservation();

        $this->assertSame([], $reservation->errors);
        $this->assertSame([], $reservation->warnings);
        $this->assertSame([], $reservation->remarks);
        $this->assertSame(0, $reservation->providerID);
        $this->assertSame(Provider::MODE_TEST, $reservation->mode);
    }

    public function testPassengersAreTravelersOfAllTripsWithoutDuplicates(): void
    {
        $ivan = Fixtures::traveler('Ivan');
        $anna = Fixtures::traveler('Anna');

        $reservation = $this->reservation(trips: [Fixtures::trip('there', [$ivan]), Fixtures::trip('back', [$ivan, $anna])]);

        $this->assertSame([$ivan, $anna], $reservation->passengers);
    }

    public function testIdentityCarriesProviderParams(): void
    {
        $reservation = $this->reservation(providerParams: ['transactions' => ['t-1', 't-2']]);

        $identity = $reservation->getIdentity();

        $this->assertSame('123456', $identity->id);
        $this->assertSame(['transactions' => ['t-1', 't-2']], $identity->params);
    }

    public function testChangeStatus(): void
    {
        $reservation = $this->reservation();

        $reservation->changeStatus(Reservation::STATUS_CANCELLED, '4');

        $this->assertTrue($reservation->isCancelled());
        $this->assertSame('4', $reservation->providerStatus);
    }

    public static function invalidStatusProvider(): iterable
    {
        yield 'provider code' => ['2'];
        yield 'unknown word' => ['accepted'];
        yield 'empty' => [''];
    }

    #[DataProvider('invalidStatusProvider')]
    public function testUnknownStatusOnCreate(string $status): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->reservation(status: $status);
    }

    public function testUnknownStatusOnChange(): void
    {
        $reservation = $this->reservation();

        $this->expectException(InvalidArgumentException::class);

        $reservation->changeStatus('2');
    }

    public function testIdIsRequired(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->reservation(id: ' ');
    }

    public function testTotalCannotBeNegative(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->reservation(total: -1);
    }

    public function testCurrencyMustBeIsoCode(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->reservation(currency: 'kzt');
    }

    public function testTripsMustBeTransferTrips(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->reservation(trips: [['price_id' => 'x']]);
    }

    /**
     * @param array<array-key, mixed> $trips
     * @param array<string, mixed> $providerParams
     */
    private function reservation(
        string $id = '123456',
        string $status = Reservation::STATUS_CREATED,
        float $total = 15000.0,
        string $currency = 'KZT',
        ?array $trips = null,
        array $providerParams = [],
    ): TransferReservation {
        return new TransferReservation(
            id: $id,
            status: $status,
            total: $total,
            currency: $currency,
            trips: $trips ?? [Fixtures::trip()],
            providerParams: $providerParams,
        );
    }
}