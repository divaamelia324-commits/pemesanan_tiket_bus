<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB; // Kunci perbaikan impor DB Facade

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'schedule_id',
        'seat_id',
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

    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }

    /**
     * RELASI UTAMA: Menghubungkan ke tabel transaksi induk
     */
    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class, 'booking_id');
    }

    /**
     * RELASI VIRTUAL PINTAR:
     * Mencari semua kawan kursi yang dibeli bersamaan berdasarkan kode transaksi yang sama.
     */
    public function groupBookings()
    {
        $refNumber = DB::table('transactions')
            ->where('booking_id', $this->id)
            ->value('reference_number');

        if (!$refNumber) {
            $refNumber = DB::table('transactions')
                ->whereIn('booking_id', function($query) {
                    $query->select('id')
                        ->from('bookings')
                        ->where('user_id', $this->user_id)
                        ->where('schedule_id', $this->schedule_id);
                })
                ->value('reference_number');
        }

        return $this->hasMany(Booking::class, 'user_id', 'user_id')
            ->where('schedule_id', $this->schedule_id)
            ->where('created_at', 'LIKE', $this->created_at->format('Y-m-d H:i') . '%');
    }
}
