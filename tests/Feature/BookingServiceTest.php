<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->service = new BookingService;
    $this->user = User::factory()->create();
    $this->property = Property::factory()->create(['price_per_night' => 80.50]);

    // Réservation existante : du jour 10 au jour 15
    $this->existing = Booking::factory()->for($this->property)->create([
        'start_date' => today()->addDays(10),
        'end_date' => today()->addDays(15),
    ]);
});

it('refuse une période qui chevauche une réservation existante', function (int $start, int $end) {
    $this->service->create($this->user, $this->property, today()->addDays($start), today()->addDays($end));
})->with([
    'chevauche le début' => [8, 11],
    'chevauche la fin' => [14, 18],
    'à l\'intérieur' => [11, 13],
    'englobe tout' => [8, 18],
    'mêmes dates' => [10, 15],
])->throws(ValidationException::class, 'disponible');

it('accepte une période libre', function (int $start, int $end) {
    $booking = $this->service->create($this->user, $this->property, today()->addDays($start), today()->addDays($end));

    expect($booking->exists)->toBeTrue()
        ->and($booking->status)->toBe(BookingStatus::Pending);
})->with([
    'bien avant' => [2, 5],
    'départ le jour d\'une arrivée' => [8, 10],
    'arrivée le jour d\'un départ' => [15, 18],
]);

it('ignore les réservations annulées', function () {
    $this->existing->update(['status' => BookingStatus::Cancelled]);

    expect($this->service->isAvailable($this->property, today()->addDays(10), today()->addDays(15)))->toBeTrue();
});

it('calcule le prix total', function () {
    $booking = $this->service->create($this->user, $this->property, today()->addDays(20), today()->addDays(23));

    expect($booking->total_price)->toBe('241.50');
});

it('refuse une date de début passée', function () {
    $this->service->create($this->user, $this->property, today()->subDay(), today()->addDays(2));
})->throws(ValidationException::class, 'passé');

it('refuse une date de fin égale à la date de début', function () {
    $this->service->create($this->user, $this->property, today()->addDays(3), today()->addDays(3));
})->throws(ValidationException::class, 'postérieure');
