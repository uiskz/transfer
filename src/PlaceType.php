<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

/**
 * Kind of a pickup or drop-off point.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
enum PlaceType: string
{
    /** Street address, hotel, office etc. */
    case Address = 'address';

    /** Airport: a flight number can be given for the trip point */
    case Airport = 'airport';

    /** Railway station: a train number can be given for the trip point */
    case RailwayStation = 'railway_station';

    /** Any other kind the provider returns */
    case Other = 'other';
}
