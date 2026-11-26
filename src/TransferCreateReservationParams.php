<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use InvalidArgumentException;
use Uiskz\Travel\ContactInformation;
use Uiskz\Travel\CreateReservationParams;
use Uiskz\Travel\Traveler;

/**
 * Parameters for booking transfer trips. Fills the common {@see CreateReservationParams} fields:
 * contacts, chosen option and passengers of all trips.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final class TransferCreateReservationParams extends CreateReservationParams
{
    /**
     * @var list<TransferTrip> Trips to book; two trips for a round trip
     */
    public array $trips;

    /**
     * @param string $searchId Id of the search the options were taken from
     * @param ContactInformation $contacts Who the provider should notify about the reservation (booker or traveler)
     * @param TransferOption $option Chosen option; for a round trip the return one is in {@see TransferOption::$returnOption}
     * @param TransferTrip ...$trips Trips to book
     * @throws InvalidArgumentException If the search id is empty or no trips are given
     */
    public function __construct(
        public string $searchId,
        ContactInformation $contacts,
        TransferOption $option,
        TransferTrip ...$trips,
    ) {
        if (trim($searchId) === '') {
            throw new InvalidArgumentException('Search id is required.');
        }
        if ($trips === []) {
            throw new InvalidArgumentException('At least one trip is required.');
        }

        $this->contacts = $contacts;
        $this->option = $option;
        $this->trips = array_values($trips);
        $this->passengers = self::uniqueTravelers($this->trips);
    }

    /**
     * Collects travelers of all trips; the same traveler in several trips is taken once.
     *
     * @param list<TransferTrip> $trips
     * @return list<Traveler>
     */
    private static function uniqueTravelers(array $trips): array
    {
        $result = [];
        foreach ($trips as $trip) {
            foreach ($trip->travelers as $traveler) {
                $result[spl_object_id($traveler)] = $traveler;
            }
        }

        return array_values($result);
    }
}