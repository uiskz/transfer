<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use InvalidArgumentException;
use Uiskz\Travel\Reservation;
use Uiskz\Travel\ReservationIdentity;
use Uiskz\Travel\Traveler;

/**
 * Transfer reservation as the provider sees it. Statuses are the common {@see Reservation} ones;
 * the provider's own status is kept in {@see $providerStatus} for logs and support only.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final class TransferReservation extends Reservation
{
    /**
     * @var list<string> Statuses a transfer reservation can have
     */
    private const array STATUSES = [
        self::STATUS_CREATED,
        self::STATUS_ISSUED,
        self::STATUS_CANCELLED,
        self::STATUS_PARTIALLY_REFUNDED,
        self::STATUS_REFUNDED,
        self::STATUS_VOID,
        self::STATUS_PAID,
        self::STATUS_EXPIRED,
    ];

    /**
     * @var list<TransferTrip> Booked trips; two trips for a round trip
     */
    public array $trips = [];

    /**
     * @param string $id Reservation id at the provider (iWay: order_id)
     * @param string $status One of the Reservation::STATUS_* constants
     * @param float $total Total price of all trips
     * @param string $currency ISO 4217 currency code of the total, e.g. "KZT"
     * @param list<TransferTrip> $trips Booked trips
     * @param string $providerNumber Number shown to the traveler and support (iWay: booker_number)
     * @param string|null $providerStatus Raw provider status, e.g. "2"; business logic uses $status
     * @param array<string, mixed> $providerParams Provider-specific ids needed to retrieve or cancel, e.g. iWay transactions
     * @throws InvalidArgumentException If the id is empty, the total is negative, the currency is not an ISO code,
     *                                   the status is unknown or trips are not TransferTrip
     */
    public function __construct(
        string $id,
        string $status,
        float $total,
        string $currency,
        array $trips = [],
        public string $providerNumber = '',
        public ?string $providerStatus = null,
        public array $providerParams = [],
    ) {
        if (trim($id) === '') {
            throw new InvalidArgumentException('Reservation id is required.');
        }
        if ($total < 0) {
            throw new InvalidArgumentException('Total cannot be negative.');
        }
        if (preg_match('/^[A-Z]{3}$/', $currency) !== 1) {
            throw new InvalidArgumentException('Currency must be a 3-letter ISO code.');
        }
        foreach ($trips as $trip) {
            if (!$trip instanceof TransferTrip) {
                throw new InvalidArgumentException('Trips must be ' . TransferTrip::class . '.');
            }
        }

        $this->id = $id;
        $this->total = $total;
        $this->currency = $currency;
        $this->changeStatus($status, $providerStatus);
        $this->trips = array_values($trips);
        $this->passengers = self::uniqueTravelers($this->trips);
    }

    /**
     * Changes the status, e.g. after retrieving or cancelling the reservation. Only common statuses are accepted.
     *
     * @param string $status One of the Reservation::STATUS_* constants
     * @param string|null $providerStatus Raw provider status
     * @return void
     * @throws InvalidArgumentException If the status is unknown
     */
    public function changeStatus(string $status, ?string $providerStatus = null): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException(sprintf('Unknown reservation status "%s".', $status));
        }

        $this->status = $status;
        $this->providerStatus = $providerStatus;
    }

    /**
     * Whether the reservation is cancelled.
     *
     * @return bool
     */
    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Returns the identity to retrieve or cancel the reservation later: id plus provider params.
     *
     * @return ReservationIdentity
     */
    public function getIdentity(): ReservationIdentity
    {
        $identity = parent::getIdentity();
        $identity->params = $this->providerParams;

        return $identity;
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