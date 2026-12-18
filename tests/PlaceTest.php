<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\Place;
use Uiskz\Transfer\PlaceType;

final class PlaceTest extends TestCase
{
    public function testDefaults(): void
    {
        $place = new Place('hotel', 'Dostyk Ave 52');

        $this->assertSame(PlaceType::Address, $place->type);
        $this->assertNull($place->coordinates);
        $this->assertNull($place->typeTitle);
        $this->assertFalse($place->isAirport());
        $this->assertFalse($place->isRailwayStation());
    }

    public function testTypeHelpers(): void
    {
        $this->assertTrue((new Place('ALA', 'Airport', PlaceType::Airport))->isAirport());
        $this->assertTrue((new Place('ALA-1', 'Station', PlaceType::RailwayStation))->isRailwayStation());
        $this->assertFalse((new Place('ALA-1', 'Station', PlaceType::RailwayStation))->isAirport());
        $this->assertTrue((new Place('RIX', 'Rixos Almaty', PlaceType::Hotel))->isHotel());
        $this->assertFalse((new Place('RIX', 'Rixos Almaty', PlaceType::Hotel))->isAirport());
        $this->assertFalse((new Place('RIX', 'Rixos Almaty', PlaceType::Hotel))->isRailwayStation());
    }

    public static function blankProvider(): iterable
    {
        yield 'empty id' => ['', 'Airport'];
        yield 'blank id' => ['  ', 'Airport'];
        yield 'empty title' => ['ALA', ''];
        yield 'blank title' => ['ALA', "\t"];
    }

    #[DataProvider('blankProvider')]
    public function testIdAndTitleAreRequired(string $id, string $title): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Place($id, $title);
    }
}