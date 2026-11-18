<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

/**
 * Something included in a transfer option, e.g. "Free waiting" = "60" or "Child seat" without value.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final readonly class OptionFeature
{
    /**
     * @param string $title Feature name as the provider calls it
     * @param string|null $value Feature value (e.g. minutes of free waiting); null if the feature has no value
     */
    public function __construct(
        public string $title,
        public ?string $value = null,
    ) {}
}
