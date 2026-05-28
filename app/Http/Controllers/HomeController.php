<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\TravelRoute;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // 1. Ambil SEMUA rute yang aktif dari database untuk kebutuhan list dropdown
        $allRoutes = TravelRoute::where('active', true)->get();

        return view('home', [
            // 2. Ini tetap diambil 6 rute saja untuk bagian rekomendasi di halaman bawah
            'routes' => $allRoutes->take(6),

            // 3. Tambahkan variabel baru ini yang menampung SEMUA data rute untuk dropdown
            'allRoutesForDropdown' => $allRoutes,

            'schedules' => Schedule::with(['route', 'bus.seats', 'details'])
                ->whereDate('departure_date', '>=', now()->toDateString())
                ->orderBy('departure_date')
                ->take(6)
                ->get(),

            'featuredBookings' => Booking::with(['schedule.route', 'details.seat'])
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }
}
