<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Terms of cancelling a reservation right now: whether it is possible, the penalty and until when it is free.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final readonly class CancellationTerms
{
    /**
     * @param bool $cancellable Whether the reservation can be cancelled right now
     * @param string|null $reason Why it cannot be cancelled, as the provider says (e.g. "It is impossible to cancel an unpaid trip")
     * @param float|null $penalty Penalty if cancelled now: 0.0 - free, null - the provider did not tell
     * @param string|null $currency ISO 4217 currency code of the penalty; required when the penalty is set
     * @param DateTimeImmutable|null $freeUntil Until when cancellation is free, if the provider tells
     * @throws InvalidArgumentException If the penalty is set without currency
     */
    public function __construct(
        public bool $cancellable,
        public ?string $reason = null,
        public ?float $penalty = null,
        public ?string $currency = null,
        public ?DateTimeImmutable $freeUntil = null,
    ) {
        if ($penalty !== null && $currency === null) {
            throw new InvalidArgumentException('Currency is required when penalty is set.');
        }
    }

    /**
     * Whether the reservation can be cancelled right now without penalty.
     *
     * @return bool False also when the penalty is unknown
     */
    public function isFree(): bool
    {
        return $this->cancellable && $this->penalty === 0.0;
    }
}