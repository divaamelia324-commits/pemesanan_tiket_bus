<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'status', 'date_from', 'date_to', 'print']);

        $query = Booking::query()
            ->with(['user', 'schedule.route', 'details.seat', 'transaction'])
            ->latest();

        if (!empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $query->where(function ($sub) use ($q) {
                $sub->where('booking_code', 'like', "%{$q}%")
                    ->orWhere('passenger_name', 'like', "%{$q}%")
                    ->orWhere('passenger_phone', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('email', 'like', "%{$q}%");
                    });
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (!empty($filters['date_from']) || !empty($filters['date_to'])) {
            $dateFrom = $filters['date_from'] ?? null;
            $dateTo = $filters['date_to'] ?? null;

            $query->whereHas('schedule', function ($s) use ($dateFrom, $dateTo) {
                if (!empty($dateFrom)) {
                    $s->whereDate('departure_date', '>=', $dateFrom);
                }
                if (!empty($dateTo)) {
                    $s->whereDate('departure_date', '<=', $dateTo);
                }
            });
        }

        return view('admin.bookings.index', [
            'bookings' => $query->get(),
            'filters' => $filters,
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'schedule.route', 'schedule.bus', 'details.seat', 'transaction']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        abort(403, 'Admin hanya dapat memonitor booking.');
    }
}