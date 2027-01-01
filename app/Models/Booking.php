<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'property_id', 'start_date', 'end_date', 'total_price', 'status'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'total_price' => 'decimal:2',
            'status' => BookingStatus::class,
        ];
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    // Règle anti-chevauchement
    public function scopeOverLapping(Builder $query, CarbonInterface $start, CarbonInterface $end): void
    {
        $query->where('status', '=!', BookingStatus::Cancelled)
            ->where('start_date', '<', $end)
            ->where('end_date', '>', 'start_date');
    }
}
