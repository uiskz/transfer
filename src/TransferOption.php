<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use DateMalformedStringException;
use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Transfer offer found by search and available for booking.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
class TransferOption
{
    /**
     * @var list<AdditionalService> Extra services the traveler may order with the trip; declared with a default
     *                              so that options serialized before it was added read as having none
     */
    public array $additionalServices = [];

    /**
     * @param string $id Provider offer id (iWay: price_id); used to book this option
     * @param float $price Price for the whole vehicle, not per passenger
     * @param string $currency ISO 4217 currency code of the price, e.g. "KZT"
     * @param string $providerId Provider that found the option (its providerID from the config, e.g. "7"):
     *                           tells the application which provider to book the option with
     * @param Place $from Pickup point
     * @param Place $to Drop-off point
     * @param Vehicle $vehicle Vehicle class of the option
     * @param ServiceType $serviceType Kind of service: transfer or chauffeur rent
     * @param PricingType $pricingType How the price is calculated
     * @param list<OptionFeature> $features What is included, e.g. free waiting or a child seat
     * @param int|null $freeWaitingMinutes Free waiting time in minutes, if the provider tells
     * @param TransferOption|null $returnOption Matching option for the return trip, if the search was round trip
     * @param int|null $freeCancellationHours Cancelling is free until this many hours before the pickup;
     *                                        null - the provider does not tell
     * @param int|null $minBookingHours The pickup must be at least this many hours after booking;
     *                                  null - the provider does not tell
     * @param list<string> $blackoutDates Dates ("Y-m-d") on which the option cannot be booked
     * @param list<AdditionalService> $additionalServices Extra services the traveler may order with the trip
     * @throws InvalidArgumentException If the id is empty, the price is negative, the currency is not an ISO code,
     *                                  hours are negative, a blackout date is not "Y-m-d"
     *                                  or a service is not AdditionalService
     */
    public function __construct(
        public string $id,
        public float $price,
        public string $currency,
        public string $providerId,
        public Place $from,
        public Place $to,
        public Vehicle $vehicle,
        public ServiceType $serviceType = ServiceType::Transfer,
        public PricingType $pricingType = PricingType::Fixed,
        public array $features = [],
        public ?int $freeWaitingMinutes = null,
        public ?TransferOption $returnOption = null,
        public ?int $freeCancellationHours = null,
        public ?int $minBookingHours = null,
        public array $blackoutDates = [],
        array $additionalServices = [],
    ) {
        if (trim($id) === '') {
            throw new InvalidArgumentException('Option id is required.');
        }
        if ($price < 0) {
            throw new InvalidArgumentException('Price cannot be negative.');
        }
        if (preg_match('/^[A-Z]{3}$/', $currency) !== 1) {
            throw new InvalidArgumentException('Currency must be a 3-letter ISO code.');
        }
        if (($freeCancellationHours ?? 0) < 0 || ($minBookingHours ?? 0) < 0) {
            throw new InvalidArgumentException('Hours cannot be negative.');
        }
        foreach ($blackoutDates as $date) {
            if (!is_string($date) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1) {
                throw new InvalidArgumentException('Blackout dates must be "Y-m-d" strings.');
            }
        }
        foreach ($additionalServices as $service) {
            if (!$service instanceof AdditionalService) {
                throw new InvalidArgumentException('Additional services must be ' . AdditionalService::class . '.');
            }
        }
        $this->additionalServices = array_values($additionalServices);
    }

    /**
     * Finds an extra service of the option by its id.
     *
     * @param string $id Provider id of the service
     * @return AdditionalService|null The service, or null if the option has none with this id
     */
    public function additionalService(string $id): ?AdditionalService
    {
        foreach ($this->additionalServices as $service) {
            if ($service->id === $id) {
                return $service;
            }
        }

        return null;
    }

    /**
     * Whether the option can be booked for a pickup at this time: not on a blackout date and not earlier than
     * {@see $minBookingHours} after now.
     *
     * @param DateTimeImmutable $pickupTime Pickup time in the time zone of the pickup point
     * @param DateTimeImmutable|null $now Current time; null - real current time (for tests)
     * @return bool
     * @throws DateMalformedStringException
     */
    public function isBookableFor(DateTimeImmutable $pickupTime, ?DateTimeImmutable $now = null): bool
    {
        if (in_array($pickupTime->format('Y-m-d'), $this->blackoutDates, true)) {
            return false;
        }
        if ($this->minBookingHours !== null) {
            $earliest = ($now ?? new DateTimeImmutable('now', $pickupTime->getTimezone()))
                ->modify('+' . $this->minBookingHours . ' hours');

            return $pickupTime >= $earliest;
        }

        return true;
    }

    /**
     * Returns a copy of the option with another return option; the current object is not changed.
     *
     * @param TransferOption|null $returnOption Option for the return trip, or null to remove it
     * @return self
     */
    public function withReturnOption(?TransferOption $returnOption): self
    {
        return new self(
            $this->id, $this->price, $this->currency, $this->providerId, $this->from, $this->to, $this->vehicle,
            $this->serviceType, $this->pricingType, $this->features, $this->freeWaitingMinutes,
            $returnOption, $this->freeCancellationHours, $this->minBookingHours, $this->blackoutDates,
            $this->additionalServices,
        );
    }

    /**
     * Pairs each option "there" with the first "back" option of the same vehicle class.
     * Options that already have a return option (given by the provider) are kept as is.
     *
     * @param list<TransferOption> $there Options for the trip there
     * @param list<TransferOption> $back Options for the trip back
     * @return list<TransferOption> Options "there" with return options set where a match was found
     */
    public static function pairWithReturn(array $there, array $back): array
    {
        return array_map(
            static function (TransferOption $option) use ($back): TransferOption {
                if ($option->returnOption !== null) {
                    return $option;
                }
                foreach ($back as $candidate) {
                    if ($candidate->vehicle->class === $option->vehicle->class) {
                        return $option->withReturnOption($candidate);
                    }
                }

                return $option;
            },
            $there,
        );
    }
}