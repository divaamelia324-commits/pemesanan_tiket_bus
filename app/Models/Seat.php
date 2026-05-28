<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\BookingDetail;
use App\Models\Bus;

class Seat extends Model
{
    use HasFactory;

    protected $table = 'kursi';

    protected $fillable = [
        'bus_id',
        'seat_number',
    ];

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class, 'bus_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(BookingDetail::class, 'seat_id');
    }
}