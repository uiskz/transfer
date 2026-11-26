<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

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
     * @param string $id Provider offer id (iWay: price_id); used to book this option
     * @param float $price Price for the whole vehicle, not per passenger
     * @param string $currency ISO 4217 currency code of the price, e.g. "KZT"
     * @param Place $from Pickup point
     * @param Place $to Drop-off point
     * @param Vehicle $vehicle Vehicle class of the option
     * @param ServiceType $serviceType Kind of service: transfer or chauffeur rent
     * @param PricingType $pricingType How the price is calculated
     * @param list<OptionFeature> $features What is included, e.g. free waiting or a child seat
     * @param int|null $freeWaitingMinutes Free waiting time in minutes, if the provider tells
     * @param TransferOption|null $returnOption Matching option for the return trip, if the search was round trip
     * @throws InvalidArgumentException If the id is empty, the price is negative or the currency is not an ISO code
     */
    public function __construct(
        public string $id,
        public float $price,
        public string $currency,
        public Place $from,
        public Place $to,
        public Vehicle $vehicle,
        public ServiceType $serviceType = ServiceType::Transfer,
        public PricingType $pricingType = PricingType::Fixed,
        public array $features = [],
        public ?int $freeWaitingMinutes = null,
        public ?TransferOption $returnOption = null,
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
            $this->id, $this->price, $this->currency, $this->from, $this->to, $this->vehicle,
            $this->serviceType, $this->pricingType, $this->features, $this->freeWaitingMinutes,
            $returnOption,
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