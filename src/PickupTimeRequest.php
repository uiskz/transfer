<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

/**
 * Request for the pickup time of a transfer option.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final readonly class PickupTimeRequest
{
    /**
     * @param string $optionId Id of the chosen {@see TransferOption}
     * @param \DateTimeImmutable $departureTime Flight or train departure/arrival time the pickup must match
     * @throws \InvalidArgumentException If the option id is empty
     */
    public function __construct(
        public string $optionId,
        public \DateTimeImmutable $departureTime,
    ) {
        if (trim($optionId) === '') {
            throw new \InvalidArgumentException('Option id is required.');
        }
    }
}
