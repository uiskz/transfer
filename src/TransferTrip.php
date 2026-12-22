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
     * @var list<string> Ids of the extra services of the option ordered for the trip; declared with a default
     *                   so that trips serialized before it was added (in stored reservations) read as having none
     */
    public array $additionalServices = [];

    /**
     * @param string $optionId Id of the chosen {@see TransferOption}
     * @param TripPoint $from Pickup point; its time is required
     * @param TripPoint $to Drop-off point
     * @param list<Traveler> $travelers Travelers of the trip, at least one
     * @param string $signText Text on the meet-and-greet sign
     * @param string $comment Comment for the driver
     * @param list<string> $additionalServices Ids of the extra services of the option ordered for the trip
     *                                         ({@see AdditionalService::$id})
     * @throws InvalidArgumentException If the option id is empty, the pickup time is missing,
     *                                   there are no travelers, a traveler is not Traveler
     *                                   or a service id is empty
     */
    public function __construct(
        public string $optionId,
        public TripPoint $from,
        public TripPoint $to,
        array $travelers,
        public string $signText = '',
        public string $comment = '',
        array $additionalServices = [],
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
        foreach ($additionalServices as $id) {
            if (!is_string($id) || trim($id) === '') {
                throw new InvalidArgumentException('Additional service ids must be non-empty strings.');
            }
        }
        $this->travelers = array_values($travelers);
        $this->additionalServices = array_values(array_unique($additionalServices));
    }
}