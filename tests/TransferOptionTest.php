<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\AdditionalService;
use Uiskz\Transfer\PricingType;
use Uiskz\Transfer\ServiceType;
use Uiskz\Transfer\Tests\Support\Fixtures;
use Uiskz\Transfer\TransferOption;

final class TransferOptionTest extends TestCase
{
    public function testDefaults(): void
    {
        $option = Fixtures::option();

        $this->assertSame(ServiceType::Transfer, $option->serviceType);
        $this->assertSame(PricingType::Fixed, $option->pricingType);
        $this->assertSame([], $option->features);
        $this->assertNull($option->freeWaitingMinutes);
        $this->assertNull($option->returnOption);
        $this->assertNull($option->freeCancellationHours);
        $this->assertNull($option->minBookingHours);
        $this->assertSame([], $option->blackoutDates);
        $this->assertSame([], $option->additionalServices);
    }

    public function testAdditionalServiceIsFoundById(): void
    {
        $seat = new AdditionalService('291', 'booster', 'Бустер', 2000.0, 'KZT', childSeat: true);
        $option = $this->withServices($seat);

        $this->assertSame($seat, $option->additionalService('291'));
        $this->assertNull($option->additionalService('999'));
    }

    public function testAdditionalServicesAreKeptByWithReturnOption(): void
    {
        $seat = new AdditionalService('291', 'booster', 'Бустер', 2000.0, 'KZT', childSeat: true);

        $option = $this->withServices($seat)->withReturnOption(Fixtures::option('back'));

        $this->assertSame([$seat], $option->additionalServices);
    }

    /**
     * An option cached before the services were added reads as having none.
     */
    public function testOptionSerializedWithoutServicesHasNone(): void
    {
        $serialized = str_replace('s:18:"additionalServices";a:0:{}', '', serialize(Fixtures::option()));
        $serialized = preg_replace_callback('/O:(\d+):"([^"]+)":(\d+):/', static fn(array $m): string => $m[2] === TransferOption::class
            ? 'O:' . $m[1] . ':"' . $m[2] . '":' . ((int) $m[3] - 1) . ':' : $m[0], $serialized, 1);

        $option = unserialize($serialized);

        $this->assertInstanceOf(TransferOption::class, $option);
        $this->assertSame([], $option->additionalServices);
    }

    public function testAdditionalServicesMustBeAdditionalServiceObjects(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TransferOption(
            'price-1', 1.0, 'KZT', '7', Fixtures::airport(), Fixtures::address(), Fixtures::vehicle(),
            additionalServices: [['id' => '291']],
        );
    }

    public function testBookingTermsAreKeptByWithReturnOption(): void
    {
        $option = $this->withTerms()->withReturnOption(Fixtures::option('back'));

        $this->assertSame(2, $option->freeCancellationHours);
        $this->assertSame(3, $option->minBookingHours);
        $this->assertSame(['2026-12-31'], $option->blackoutDates);
    }

    public function testPickupTooSoonIsNotBookable(): void
    {
        $now = new DateTimeImmutable('2026-12-20 10:00');

        $this->assertFalse($this->withTerms()->isBookableFor(new DateTimeImmutable('2026-12-20 12:59'), $now));
        $this->assertTrue($this->withTerms()->isBookableFor(new DateTimeImmutable('2026-12-20 13:00'), $now));
    }

    public function testBlackoutDateIsNotBookable(): void
    {
        $now = new DateTimeImmutable('2026-12-20 10:00');

        $this->assertFalse($this->withTerms()->isBookableFor(new DateTimeImmutable('2026-12-31 15:00'), $now));
    }

    public function testWithoutTermsEveryTimeIsBookable(): void
    {
        $this->assertTrue(Fixtures::option()->isBookableFor(new DateTimeImmutable('2026-12-31 15:00'), new DateTimeImmutable('2026-12-31 14:59')));
    }

    public function testNegativeHoursAreRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TransferOption('price-1', 1, 'KZT', '7', Fixtures::airport(), Fixtures::address(), Fixtures::vehicle(), freeCancellationHours: -1);
    }

    public function testBlackoutDateMustBeYmd(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TransferOption('price-1', 1, 'KZT', '7', Fixtures::airport(), Fixtures::address(), Fixtures::vehicle(), blackoutDates: ['31.12.2026']);
    }

    private function withServices(AdditionalService ...$services): TransferOption
    {
        return new TransferOption(
            'price-1', 1.0, 'KZT', '7', Fixtures::airport(), Fixtures::address(), Fixtures::vehicle(),
            additionalServices: $services,
        );
    }

    private function withTerms(): TransferOption
    {
        return new TransferOption(
            'price-1', 1, 'KZT', '7', Fixtures::airport(), Fixtures::address(), Fixtures::vehicle(),
            freeCancellationHours: 2, minBookingHours: 3, blackoutDates: ['2026-12-31'],
        );
    }

    public function testFreeOptionIsAllowed(): void
    {
        $this->assertSame(0.0, Fixtures::option(price: 0)->price);
    }

    public function testIdIsRequired(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fixtures::option(id: ' ');
    }

    public function testPriceCannotBeNegative(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fixtures::option(price: -1);
    }

    public static function invalidCurrencyProvider(): iterable
    {
        yield 'lower case' => ['kzt'];
        yield 'too short' => ['KZ'];
        yield 'too long' => ['KZTT'];
        yield 'empty' => [''];
    }

    #[DataProvider('invalidCurrencyProvider')]
    public function testCurrencyMustBeIsoCode(string $currency): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TransferOption('price-1', 100, $currency, '7', Fixtures::airport(), Fixtures::address(), Fixtures::vehicle());
    }

    public function testWithReturnOptionDoesNotChangeOriginal(): void
    {
        $there = Fixtures::option('there');
        $back = Fixtures::option('back');

        $paired = $there->withReturnOption($back);

        $this->assertNotSame($there, $paired);
        $this->assertSame($back, $paired->returnOption);
        $this->assertNull($there->returnOption);
        $this->assertSame('there', $paired->id);
    }

    public function testPairWithReturnBySameVehicleClass(): void
    {
        $result = TransferOption::pairWithReturn(
            [Fixtures::option('there-comfort', 'Comfort'), Fixtures::option('there-van', 'Minivan')],
            [Fixtures::option('back-van', 'Minivan'), Fixtures::option('back-comfort', 'Comfort')],
        );

        $this->assertSame('back-comfort', $result[0]->returnOption?->id);
        $this->assertSame('back-van', $result[1]->returnOption?->id);
    }

    public function testPairWithReturnTakesFirstMatch(): void
    {
        $result = TransferOption::pairWithReturn(
            [Fixtures::option('there')],
            [Fixtures::option('back-1'), Fixtures::option('back-2')],
        );

        $this->assertSame('back-1', $result[0]->returnOption?->id);
    }

    public function testPairWithReturnLeavesOptionWithoutMatch(): void
    {
        $result = TransferOption::pairWithReturn(
            [Fixtures::option('there', 'Business')],
            [Fixtures::option('back', 'Comfort')],
        );

        $this->assertNull($result[0]->returnOption);
    }

    public function testPairWithReturnKeepsReturnGivenByProvider(): void
    {
        $fromProvider = Fixtures::option('from-provider');

        $result = TransferOption::pairWithReturn(
            [Fixtures::option('there', returnOption: $fromProvider)],
            [Fixtures::option('back')],
        );

        $this->assertSame($fromProvider, $result[0]->returnOption);
    }

    public function testPairWithReturnWithoutReturnOptions(): void
    {
        $there = [Fixtures::option('a'), Fixtures::option('b')];

        $this->assertSame($there, TransferOption::pairWithReturn($there, []));
    }
}