<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

/**
 * Kind of service offered by a transfer option.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
enum ServiceType: string
{
    /** Ride from one point to another */
    case Transfer = 'transfer';

    /** Car with a driver rented for some time */
    case ChauffeurRent = 'chauffeur_rent';
}
