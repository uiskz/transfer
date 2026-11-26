<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use InvalidArgumentException;
use Uiskz\Travel\Traveler;

/**
 * One trip to book: chosen option, route with times and who travels.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
class TransferTrip
{
    /**
     * @var list<Traveler> Travelers of the trip
     */
    public array $travelers;

    /**
     * @param string $optionId Id of the chosen {@see TransferOption}
     * @param TripPoint $from Pickup point; its time is required
     * @param TripPoint $to Drop-off point
     * @param list<Traveler> $travelers Travelers of the trip, at least one
     * @param string $signText Text on the meet-and-greet sign
     * @param string $comment Comment for the driver
     * @throws InvalidArgumentException If the option id is empty, the pickup time is missing,
     *                                   there are no travelers or a traveler is not Traveler
     */
    public function __construct(
        public string $optionId,
        public TripPoint $from,
        public TripPoint $to,
        array $travelers,
        public string $signText = '',
        public string $comment = '',
    ) {
        if (trim($optionId) === '') {
            throw new InvalidArgumentException('Option id is required.');
        }
        if ($from->time === null) {
            throw new InvalidArgumentException('Pickup time is required.');
        }
        if ($travelers === []) {
            throw new InvalidArgumentException('At least one traveler is required.');
        }
        foreach ($travelers as $traveler) {
            if (!$traveler instanceof Traveler) {
                throw new InvalidArgumentException('Travelers must be ' . Traveler::class . '.');
            }
        }
        $this->travelers = array_values($travelers);
    }
}