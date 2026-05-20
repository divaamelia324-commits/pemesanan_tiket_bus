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
        $routes = TravelRoute::where('active', true)->get();

        // Gabungkan semua kota asal + tujuan
        $allCities = $routes
            ->pluck('origin')
            ->merge($routes->pluck('destination'))
            ->unique()
            ->sort()
            ->values();

        return view('home', [
            'routes' => $routes->take(6),

            'allCities' => $allCities,

            'schedules' => Schedule::with(['route', 'bus', 'seats'])
                ->whereDate('departure_date', '>=', now()->toDateString())
                ->orderBy('departure_date')
                ->take(6)
                ->get(),

            'featuredBookings' => Booking::with(['schedule.route', 'seat'])
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }
}