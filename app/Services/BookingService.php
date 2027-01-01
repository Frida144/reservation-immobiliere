<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Validation\ValidationException;

class BookingService
{
    // Vérifie si une propriété est disponible pour une période donnée
    public function isAvailable(Property $property, CarbonInterface $start, CarbonInterface $end): bool
    {
        return ! $property->bookings()->overlapping($start, $end)->exists();
    }

    // Calcul du prix total : nombre de nuits x prix par nuit
    public function calculateTotal(Property $property, CarbonInterface $start, CarbonInterface $end): float
    {
        $nights = (int) $start->diffInDays($end);

        return round($nights * (float) $property->price_per_night, 2);
    }

    // Création d'une réservation
    public function create(User $user, Property $property, CarbonInterface $start, CarbonInterface $end): Booking
    {
        if ($start->lt(today())) {
            throw ValidationException::withMessages(['start_date' => 'La date de début ne peut pas être dans le passé.']);
        }
        if ($end->lte($start)) {
            throw ValidationException::withMessages(['end_date' => 'La date de fin doit être postérieure à la date de début.']);
        }
        if (! $this->isAvailable($property, $start, $end)) {
            throw ValidationException::withMessages(['start_date' => 'la propriété n\'est pas disponible pour les dates sélectionnées.']);
        }

        return $property->bookings()->create([
            'user_id' => $user->id,
            'property_id' => $property->id,
            'start_date' => $start,
            'end_date' => $end,
            'total_price' => ($this->calculateTotal($property, $start, $end)),
            'status' => BookingStatus::Pending,
        ]);
    }
}
