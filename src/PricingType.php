<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

/**
 * How the price of a transfer option is calculated.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
enum PricingType: string
{
    /** Fixed price for the route */
    case Fixed = 'fixed';

    /** Price depends on the distance */
    case PerKilometer = 'per_km';
}
