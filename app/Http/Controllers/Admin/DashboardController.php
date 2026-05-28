<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\Schedule;
use App\Models\Transaction;
use App\Models\TravelRoute;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        return view('admin.dashboard', [
            'busCount' => Bus::count(),
            'routeCount' => TravelRoute::count(),
            'scheduleCount' => Schedule::count(),
            'bookingCount' => Booking::count(),
            'transactionCount' => Transaction::count(),
            'activeBusCount' => Bus::where('status', 'active')->count(),
            'inactiveBusCount' => Bus::where('status', 'inactive')->count(),
            'todayScheduleCount' => Schedule::whereDate('departure_date', $today)->count(),
            'upcomingScheduleCount' => Schedule::whereDate('departure_date', '>=', $today)->where('status', 'active')->count(),
            'recentBookings' => Booking::with(['user', 'schedule.route', 'details.seat', 'transaction'])
                ->latest()
                ->take(6)
                ->get(),
            'recentTransactions' => Transaction::with(['booking.user', 'booking.schedule.route'])
                ->latest()
                ->take(6)
                ->get(),
            'todaySchedules' => Schedule::with(['bus', 'route'])
                ->whereDate('departure_date', $today)
                ->orderBy('departure_time')
                ->take(8)
                ->get(),
            'pendingTransactions' => Transaction::with('booking.schedule.route')
                ->where('status', 'pending')
                ->latest()
                ->take(6)
                ->get(),
        ]);
    }
}