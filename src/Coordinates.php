<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use InvalidArgumentException;

/**
 * Geographic coordinates of a place.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final readonly class Coordinates
{
    /**
     * @param float $latitude Latitude in degrees, from -90 to 90
     * @param float $longitude Longitude in degrees, from -180 to 180
     * @throws InvalidArgumentException If a value is out of range
     */
    public function __construct(
        public float $latitude,
        public float $longitude,
    ) {
        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            throw new InvalidArgumentException('Invalid coordinates.');
        }
    }
}