<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\Place;
use Uiskz\Transfer\Tests\Support\Fixtures;
use Uiskz\Transfer\TransferSearchRequest;

final class TransferSearchRequestTest extends TestCase
{
    private DateTimeImmutable $now;

    protected function setUp(): void
    {
        $this->now = new DateTimeImmutable('2030-01-01 12:00');
    }

    public function testOneWay(): void
    {
        $request = $this->request();

        $this->assertFalse($request->isRoundTrip());
        $this->assertNull($request->returnAt);
        $this->assertSame(1, $request->passengers);
    }

    public function testRoundTrip(): void
    {
        $request = $this->request(returnAt: new DateTimeImmutable('2030-01-15 18:00'), passengers: 3);

        $this->assertTrue($request->isRoundTrip());
        $this->assertSame(3, $request->passengers);
    }

    public function testDepartureAtCurrentMomentIsAllowed(): void
    {
        $this->assertSame($this->now, $this->request(departureAt: $this->now)->departureAt);
    }

    public function testDepartureInThePast(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->request(departureAt: $this->now->modify('-1 minute'));
    }

    public function testReturnBeforeDeparture(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->request(returnAt: new DateTimeImmutable('2030-01-09 10:00'));
    }

    public function testReturnAtSameTimeAsDeparture(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->request(returnAt: new DateTimeImmutable('2030-01-10 10:00'));
    }

    public function testIdIsRequired(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->request(id: '');
    }

    public function testOriginAndDestinationMustDiffer(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->request(to: Fixtures::airport());
    }

    public function testAtLeastOnePassenger(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->request(passengers: 0);
    }

    private function request(
        string $id = 'search-1',
        ?Place $to = null,
        ?DateTimeImmutable $departureAt = null,
        ?DateTimeImmutable $returnAt = null,
        int $passengers = 1,
    ): TransferSearchRequest {
        return new TransferSearchRequest(
            id: $id,
            from: Fixtures::airport(),
            to: $to ?? Fixtures::address(),
            departureAt: $departureAt ?? new DateTimeImmutable('2030-01-10 10:00'),
            returnAt: $returnAt,
            passengers: $passengers,
            now: $this->now,
        );
    }
}