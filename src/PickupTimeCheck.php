<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Result of checking the pickup time chosen by the traveler.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final readonly class PickupTimeCheck
{
    /**
     * @param bool $acceptable Whether the chosen pickup time is acceptable
     * @param string|null $message Why the time is not acceptable, as the provider says
     * @param DateTimeImmutable|null $recommended Time the provider suggests instead, if it tells
     * @throws InvalidArgumentException If a recommended time is given for an acceptable pickup time
     */
    public function __construct(
        public bool $acceptable,
        public ?string $message = null,
        public ?DateTimeImmutable $recommended = null,
    ) {
        if ($acceptable && $recommended !== null) {
            throw new InvalidArgumentException('Recommended time makes sense only for an unacceptable pickup time.');
        }
    }

    /**
     * Creates a result for an acceptable pickup time.
     *
     * @param string|null $message Warning from the provider, e.g. "delivery in time is not guaranteed"
     * @return self
     */
    public static function acceptable(?string $message = null): self
    {
        return new self(true, $message);
    }

    /**
     * Creates a result for a pickup time that is not acceptable.
     *
     * @param string|null $message Why the time is not acceptable
     * @param DateTimeImmutable|null $recommended Time the provider suggests instead
     * @return self
     */
    public static function rejected(?string $message = null, ?DateTimeImmutable $recommended = null): self
    {
        return new self(false, $message, $recommended);
    }
}