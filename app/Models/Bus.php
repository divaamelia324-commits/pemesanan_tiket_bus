<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\Schedule;
use App\Models\Seat;

class Bus extends Model
{
    use HasFactory;

    protected $table = 'bus';

    protected $fillable = [
        'name',
        'rating',
        'plate_number',
        'class_type',
        'seat_capacity',
        'facilities',
        'status',
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class, 'bus_id');
    }
}