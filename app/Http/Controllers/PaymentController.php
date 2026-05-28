<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(Booking $booking): View
    {
        $booking->load(['transaction', 'schedule.route', 'schedule.bus', 'details.seat']);

        abort_unless(auth()->check() && auth()->id() === $booking->user_id, 403);

        return view('bookings.payment', [
            'booking' => $booking,
            'allDetails' => $booking->details,
        ]);
    }

    public function confirm(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless(auth()->check() && auth()->id() === $booking->user_id, 403);

        $booking->load('transaction');

        if (! $booking->transaction) {
            abort(404);
        }

        if ($booking->status === 'cancelled') {
            return redirect()->route('bookings.show', $booking)
                ->with('error', 'Booking sudah dibatalkan.');
        }

        if ($booking->transaction->status === 'lunas') {
            return redirect()->route('bookings.ticket', $booking)
                ->with('success', 'Pembayaran sudah selesai.');
        }

        if ($booking->transaction->status === 'dibatalkan') {
            return redirect()->route('bookings.show', $booking)
                ->with('error', 'Transaksi sudah dibatalkan.');
        }

        $booking->transaction->update([
            'status' => 'lunas',
        ]);

        $booking->update([
            'status' => 'confirmed',
        ]);

        \App\Models\BookingDetail::where('booking_id', $booking->id)
            ->update([
                'status' => 'booked',
            ]);

        return redirect()->route('bookings.ticket', $booking)
            ->with('success', 'Pembayaran berhasil, tiket sudah aktif.');
    }
}