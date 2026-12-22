<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\AdditionalService;

final class AdditionalServiceTest extends TestCase
{
    public function testDefaults(): void
    {
        $service = new AdditionalService('274', 'tollroad', 'Платная дорога', 7800.0, 'KZT');

        $this->assertSame('274', $service->id);
        $this->assertSame('tollroad', $service->type);
        $this->assertSame('Платная дорога', $service->name);
        $this->assertSame(7800.0, $service->price);
        $this->assertSame('KZT', $service->currency);
        $this->assertFalse($service->childSeat);
        $this->assertFalse($service->included);
    }

    public function testFreeServiceIsAllowed(): void
    {
        $service = new AdditionalService('1', 'table', 'Табличка', 0.0, 'KZT', included: true);

        $this->assertTrue($service->included);
    }

    public static function invalidProvider(): iterable
    {
        yield 'no id' => [' ', 'booster', 1.0, 'KZT'];
        yield 'no type' => ['1', '', 1.0, 'KZT'];
        yield 'negative price' => ['1', 'booster', -1.0, 'KZT'];
        yield 'not ISO currency' => ['1', 'booster', 1.0, 'kzt'];
    }

    #[DataProvider('invalidProvider')]
    public function testInvalid(string $id, string $type, float $price, string $currency): void
    {
        $this->expectException(InvalidArgumentException::class);

        new AdditionalService($id, $type, 'Service', $price, $currency);
    }
}
