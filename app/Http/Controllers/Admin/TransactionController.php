<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'in:bank_transfer,qris'],
            'status' => ['nullable', 'in:pending,lunas,dibatalkan'],
            'q' => ['nullable', 'string', 'max:80'],
        ]);

        $query = Transaction::query()
            ->with(['booking.user', 'booking.schedule.route', 'booking.details.seat'])
            ->latest();

        $search = trim((string) ($validated['q'] ?? ''));
        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery
                    ->where('reference_number', 'like', "%{$search}%")
                    ->orWhereHas('booking', function ($bookingQuery) use ($search) {
                        $bookingQuery
                            ->where('booking_code', 'like', "%{$search}%")
                            ->orWhere('passenger_name', 'like', "%{$search}%")
                            ->orWhere('passenger_email', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($userQuery) use ($search) {
                                $userQuery->where('email', 'like', "%{$search}%");
                            });
                    });
            });
        }

        if (!empty($validated['payment_method'])) {
            $query->where('payment_method', $validated['payment_method']);
        }

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (!empty($validated['date_from'])) {
            $query->where('created_at', '>=', Carbon::parse($validated['date_from'])->startOfDay());
        }

        if (!empty($validated['date_to'])) {
            $query->where('created_at', '<=', Carbon::parse($validated['date_to'])->endOfDay());
        }

        return view('admin.transactions.index', [
            'transactions' => $query->get(),
            'filters' => [
                'date_from' => $validated['date_from'] ?? null,
                'date_to' => $validated['date_to'] ?? null,
                'payment_method' => $validated['payment_method'] ?? null,
                'status' => $validated['status'] ?? null,
                'q' => $search !== '' ? $search : null,
            ],
        ]);
    }

    public function verify(Request $request, Transaction $transaction): RedirectResponse
    {
        abort(403, 'Admin hanya dapat memonitor transaksi.');
    }
}