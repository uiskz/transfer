<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests\Support;

use DateTimeImmutable;
use Uiskz\Transfer\Coordinates;
use Uiskz\Transfer\Place;
use Uiskz\Transfer\PlaceType;
use Uiskz\Transfer\TransferOption;
use Uiskz\Transfer\TransferTrip;
use Uiskz\Transfer\TripPoint;
use Uiskz\Transfer\Vehicle;
use Uiskz\Travel\ContactInformation;
use Uiskz\Travel\Traveler;

/**
 * Builders of valid objects, so each test changes only what it checks.
 */
final class Fixtures
{
    public static function airport(string $id = 'ALA'): Place
    {
        return new Place($id, 'Almaty International Airport', PlaceType::Airport, new Coordinates(43.3521, 77.0405));
    }

    public static function station(string $id = 'ALA-1'): Place
    {
        return new Place($id, 'Almaty-1 railway station', PlaceType::RailwayStation);
    }

    public static function address(string $id = 'hotel'): Place
    {
        return new Place($id, 'Dostyk Ave 52, Almaty');
    }

    public static function vehicle(string $class = 'Comfort'): Vehicle
    {
        return new Vehicle($class, ['Toyota Camry'], capacity: 3, luggage: 3);
    }

    public static function option(
        string $id = 'price-1',
        string $vehicleClass = 'Comfort',
        float $price = 15000.0,
        ?TransferOption $returnOption = null,
    ): TransferOption {
        return new TransferOption(
            id: $id,
            price: $price,
            currency: 'KZT',
            providerId: '7',
            from: self::airport(),
            to: self::address(),
            vehicle: self::vehicle($vehicleClass),
            returnOption: $returnOption,
        );
    }

    public static function traveler(string $firstName = 'Ivan', string $lastName = 'Ivanov'): Traveler
    {
        $traveler = new Traveler();
        $traveler->firstName = $firstName;
        $traveler->lastName = $lastName;
        $traveler->contacts = self::contacts();

        return $traveler;
    }

    public static function contacts(): ContactInformation
    {
        $contacts = new ContactInformation();
        $contacts->email = 'ivan@example.com';
        $contacts->countryPhoneCode = '7';
        $contacts->phoneNumber = '7010000000';

        return $contacts;
    }

    /**
     * @param list<Traveler>|null $travelers
     */
    public static function trip(string $optionId = 'price-1', ?array $travelers = null): TransferTrip
    {
        return new TransferTrip(
            optionId: $optionId,
            from: new TripPoint(self::airport(), new DateTimeImmutable('2030-01-10 10:00'), flightNumber: 'KC 901'),
            to: new TripPoint(self::address()),
            travelers: $travelers ?? [self::traveler()],
            signText: 'Ivan Ivanov',
        );
    }
}