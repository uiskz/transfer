<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

use DateTimeImmutable;
use Uiskz\Travel\ProviderInterface;
use Uiskz\Travel\CreateReservationParams;
use Uiskz\Travel\ReservationIdentity;

/**
 * Contract of a transfer provider: places, search, pickup time, booking, confirming, retrieving and cancelling
 * reservations.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
interface TransferProviderInterface extends ProviderInterface
{
    /**
     * Finds airports, railway stations, hotels and addresses by text, for autocomplete.
     *
     * Given a place and a radius, places within the radius around it come first, e.g. the airports near the pickup
     * address chosen before; places farther away are not excluded.
     *
     * @param string $query Part of a name or address
     * @param string|null $nearPlaceId Id of a {@see Place} found before, around which places come first
     * @param int|null $radius Radius around $nearPlaceId, meters; ignored without $nearPlaceId
     * @return list<Place>
     */
    public function searchPlaces(string $query, ?string $nearPlaceId = null, ?int $radius = null): array;

    /**
     * Searches transfer options for the route and time; for a round trip options have return options set.
     *
     * @param TransferSearchRequest $request Route, time and passengers
     * @return TransferSearchResponse Found options, possibly empty
     */
    public function search(TransferSearchRequest $request): TransferSearchResponse;

    /**
     * Pickup time recommended by the provider for the option and the flight or train time.
     *
     * @param string $optionId Id of the chosen {@see TransferOption}
     * @param DateTimeImmutable $departureTime Flight or train departure/arrival time the pickup must match
     * @return DateTimeImmutable
     */
    public function getRecommendedPickupTime(string $optionId, DateTimeImmutable $departureTime): DateTimeImmutable;

    /**
     * Checks whether the pickup time chosen by the traveler is acceptable for the flight or train time.
     *
     * @param string $optionId Id of the chosen {@see TransferOption}
     * @param DateTimeImmutable $departureTime Flight or train departure/arrival time
     * @param DateTimeImmutable $pickupTime Pickup time chosen by the traveler
     * @return PickupTimeCheck
     */
    public function checkPickupTime(string $optionId, DateTimeImmutable $departureTime, DateTimeImmutable $pickupTime): PickupTimeCheck;

    /**
     * Books the chosen option for the given trips and travelers.
     *
     * @param TransferCreateReservationParams $params
     * @return TransferReservation Created reservation
     */
    public function createReservation(CreateReservationParams $params): TransferReservation;

    /**
     * Confirms a created reservation after it is paid on our side, so that the provider carries it out.
     * Until it is confirmed the provider may not show it, carry it out or let it be cancelled
     * (iWay: POST /orders/approve/{transaction}).
     *
     * @param ReservationIdentity $identity Reservation id and provider params from {@see TransferReservation::getIdentity()}
     * @return TransferReservation Reservation with the status after confirming
     */
    public function confirmReservation(ReservationIdentity $identity): TransferReservation;

    /**
     * Returns the current state of a reservation from the provider.
     *
     * @param ReservationIdentity $identity Reservation id and provider params from {@see TransferReservation::getIdentity()}
     * @return TransferReservation
     */
    public function retrieveReservation(ReservationIdentity $identity): TransferReservation;

    /**
     * Returns whether the reservation can be cancelled right now and on what terms.
     *
     * @param ReservationIdentity $identity Reservation id and provider params from {@see TransferReservation::getIdentity()}
     * @return CancellationTerms
     */
    public function getCancellationTerms(ReservationIdentity $identity): CancellationTerms;

    /**
     * Cancels the reservation.
     *
     * @param ReservationIdentity $identity Reservation id and provider params from {@see TransferReservation::getIdentity()}
     * @return TransferReservation Reservation with the status after cancelling
     */
    public function cancelReservation(ReservationIdentity $identity): TransferReservation;
}