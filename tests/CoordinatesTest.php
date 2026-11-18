<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\Coordinates;

final class CoordinatesTest extends TestCase
{
    public function testValid(): void
    {
        $coordinates = new Coordinates(43.3521, 77.0405);

        $this->assertSame(43.3521, $coordinates->latitude);
        $this->assertSame(77.0405, $coordinates->longitude);
    }

    public function testBoundariesAreAllowed(): void
    {
        $this->assertSame(-90.0, (new Coordinates(-90, -180))->latitude);
        $this->assertSame(180.0, (new Coordinates(90, 180))->longitude);
    }

    public static function invalidProvider(): iterable
    {
        yield 'latitude above 90' => [90.1, 0];
        yield 'latitude below -90' => [-90.1, 0];
        yield 'longitude above 180' => [0, 180.1];
        yield 'longitude below -180' => [0, -180.1];
    }

    #[DataProvider('invalidProvider')]
    public function testInvalid(float $latitude, float $longitude): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Coordinates($latitude, $longitude);
    }
}