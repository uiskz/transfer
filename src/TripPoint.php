<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * A place within a particular trip: when and by what the traveler arrives or departs there.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final readonly class TripPoint
{
    /**
     * @param Place $place The place itself
     * @param DateTimeImmutable|null $time Pickup time for the start point; arrival time for the finish point, if known
     * @param string|null $flightNumber Flight number; only for an airport
     * @param string|null $terminal Airport terminal, if known
     * @param string|null $trainNumber Train number; only for a railway station
     * @param string|null $carriage Train carriage number, if known
     * @throws InvalidArgumentException If a flight is given not for an airport or a train not for a railway station
     */
    public function __construct(
        public Place $place,
        public ?DateTimeImmutable $time = null,
        public ?string $flightNumber = null,
        public ?string $terminal = null,
        public ?string $trainNumber = null,
        public ?string $carriage = null,
    ) {
        if ($flightNumber !== null && !$place->isAirport()) {
            throw new InvalidArgumentException('Flight number is allowed only for an airport.');
        }
        if ($trainNumber !== null && !$place->isRailwayStation()) {
            throw new InvalidArgumentException('Train number is allowed only for a railway station.');
        }
    }
}