<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Bus;
use App\Models\Seat;
use App\Models\Supir;
use App\Models\TravelRoute;

class Schedule extends Model
{
    use HasFactory;

    protected $table = 'jadwal_keberangkatan';

    protected $fillable = [
        'bus_id',
        'route_id',
        'supir_id',
        'departure_date',
        'departure_time',
        'arrival_time',
        'price',
        'seat_count',
        'status',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'price' => 'integer',
        'seat_count' => 'integer',
    ];

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(TravelRoute::class, 'route_id');
    }

    public function supir(): BelongsTo
    {
        return $this->belongsTo(Supir::class, 'supir_id');
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class, 'bus_id', 'bus_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(BookingDetail::class, 'schedule_id');
    }

    public function getSeatsWithStatusAttribute()
    {
        $bus = $this->relationLoaded('bus') ? $this->bus : $this->bus()->first();
        $seats = $bus
            ? ($bus->relationLoaded('seats') ? $bus->seats : $bus->seats()->get())
            : collect();

        $details = $this->relationLoaded('details') ? $this->details : $this->details()->get();
        $detailBySeat = $details->keyBy('seat_id');

        return $seats->map(function (Seat $seat) use ($detailBySeat) {
            $detail = $detailBySeat->get($seat->id);
            $seat->status = $detail ? $detail->status : 'available';
            $seat->booking_detail = $detail;
            return $seat;
        });
    }
}