<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Transfer search conditions: route, pickup time, optional return trip and number of passengers.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final readonly class TransferSearchRequest
{
    /**
     * @param string $id Search id: links search results with the later booking
     * @param Place $from Pickup point
     * @param Place $to Drop-off point
     * @param DateTimeImmutable $departureAt Pickup date and time for the trip there
     * @param DateTimeImmutable|null $returnAt Pickup date and time for the return trip; null for one way
     * @param int $passengers Number of passengers
     * @param DateTimeImmutable|null $now Current time for the "not in the past" check; null - real current time (for tests)
     * @throws InvalidArgumentException If the id is empty, the points are the same, the departure is in the past,
     *                                   the return is not after the departure or there are no passengers
     */
    public function __construct(
        public string             $id,
        public Place              $from,
        public Place              $to,
        public DateTimeImmutable  $departureAt,
        public ?DateTimeImmutable $returnAt = null,
        public int                $passengers = 1,
        ?DateTimeImmutable        $now = null,
    ) {
        if (trim($id) === '') {
            throw new InvalidArgumentException('Search id is required.');
        }
        if ($from->id === $to->id) {
            throw new InvalidArgumentException('Origin and destination must differ.');
        }
        if ($departureAt < ($now ?? new DateTimeImmutable())) {
            throw new InvalidArgumentException('Departure cannot be in the past.');
        }
        if ($returnAt !== null && $returnAt <= $departureAt) {
            throw new InvalidArgumentException('Return must be after departure.');
        }
        if ($passengers < 1) {
            throw new InvalidArgumentException('At least one passenger is required.');
        }
    }

    /**
     * Whether the search is for a trip there and back.
     *
     * @return bool
     */
    public function isRoundTrip(): bool
    {
        return $this->returnAt !== null;
    }
}
