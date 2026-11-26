<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use InvalidArgumentException;

/**
 * Vehicle class of a transfer option.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final readonly class Vehicle
{
    /**
     * @param string $class Vehicle class name, e.g. "Comfort"
     * @param list<string> $models Example models, e.g. ['Toyota Camry', 'Kia K5']
     * @param int|null $capacity Maximum number of passengers, if known
     * @param int|null $luggage Maximum number of suitcases, if known
     * @param string|null $imageUrl Full URL of the vehicle image, if any
     * @throws InvalidArgumentException If the capacity is not positive
     */
    public function __construct(
        public string $class,
        public array $models = [],
        public ?int $capacity = null,
        public ?int $luggage = null,
        public ?string $imageUrl = null,
    ) {
        if ($capacity !== null && $capacity < 1) {
            throw new InvalidArgumentException('Capacity must be positive.');
        }
    }
}