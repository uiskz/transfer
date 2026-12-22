<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use InvalidArgumentException;

/**
 * Extra service of a transfer option the traveler may order with the trip, e.g. a child seat, a toll road or
 * a meet-and-greet sign at an extra cost. At most one service of each type is ordered for a trip.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final readonly class AdditionalService
{
    /**
     * @param string $id Provider id of the service in the option; send it with the trip to order the service
     * @param string $type Kind of the service as the provider names it (iWay: "booster", "tollroad", "table");
     *                     a trip takes at most one service of a type
     * @param string $name Name as the provider gives it, in the language of the search
     * @param float $price Price of the service for the trip
     * @param string $currency ISO 4217 currency code of the price
     * @param bool $childSeat Whether the service is a seat for a child: each one is a child among the travelers
     * @param bool $included Whether the service is already in the price of the option: it is not ordered
     * @throws InvalidArgumentException If the id or the type is empty, the price is negative or the currency is not an ISO code
     */
    public function __construct(
        public string $id,
        public string $type,
        public string $name,
        public float $price,
        public string $currency,
        public bool $childSeat = false,
        public bool $included = false,
    ) {
        if (trim($id) === '' || trim($type) === '') {
            throw new InvalidArgumentException('Additional service id and type are required.');
        }
        if ($price < 0) {
            throw new InvalidArgumentException('Price cannot be negative.');
        }
        if (preg_match('/^[A-Z]{3}$/', $currency) !== 1) {
            throw new InvalidArgumentException('Currency must be a 3-letter ISO code.');
        }
    }
}
