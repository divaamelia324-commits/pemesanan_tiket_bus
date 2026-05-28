<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

use App\Models\BookingDetail;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'pemesanan';

    protected $fillable = [
        'booking_code',
        'user_id',
        'schedule_id',
        'passenger_name',
        'passenger_phone',
        'passenger_email',
        'notes',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(BookingDetail::class, 'booking_id');
    }

    /**
     * RELASI UTAMA: Menghubungkan ke tabel transaksi induk
     */
    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class, 'booking_id');
    }
}
