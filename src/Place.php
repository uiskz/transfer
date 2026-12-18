<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use InvalidArgumentException;

/**
 * A pickup or drop-off point: airport, railway station or address.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final readonly class Place
{
    /**
     * @param string $id Provider place id (iWay: Google Place ID)
     * @param string $title Human-readable name or address, e.g. "Almaty International Airport"
     * @param PlaceType $type Kind of the place
     * @param Coordinates|null $coordinates Coordinates of the place, if known
     * @param string|null $typeTitle Type name as the provider calls it, e.g. "Аэропорт"; for display only
     * @throws InvalidArgumentException If the id or title is empty
     */
    public function __construct(
        public string $id,
        public string $title,
        public PlaceType $type = PlaceType::Address,
        public ?Coordinates $coordinates = null,
        public ?string $typeTitle = null,
    ) {
        if (trim($id) === '' || trim($title) === '') {
            throw new InvalidArgumentException('Place id and title are required.');
        }
    }

    /**
     * Whether the place is an airport.
     *
     * @return bool
     */
    public function isAirport(): bool
    {
        return $this->type === PlaceType::Airport;
    }

    /**
     * Whether the place is a hotel.
     *
     * @return bool
     */
    public function isHotel(): bool
    {
        return $this->type === PlaceType::Hotel;
    }

    /**
     * Whether the place is a railway station.
     *
     * @return bool
     */
    public function isRailwayStation(): bool
    {
        return $this->type === PlaceType::RailwayStation;
    }
}