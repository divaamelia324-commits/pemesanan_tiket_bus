<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Admin;
use App\Models\Bus;
use App\Models\Schedule;
use App\Models\TravelRoute;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@haryanto.test'],
            [
                'name' => 'Admin PO Haryanto',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@haryanto.test'],
            [
                'name' => 'User Demo',
                'password' => Hash::make('password'),
            ]
        );

       $routes = collect([
    // Rute Utama
    ['origin' => 'Surabaya', 'destination' => 'Denpasar', 'transit_points' => 'Pasuruan, Probolinggo, Situbondo, Banyuwangi', 'description' => 'Rute utama Surabaya ke Denpasar lintas Bali.'],

    // Rute Wilayah Tengah & Barat
    ['origin' => 'Solo', 'destination' => 'Purwantoro', 'transit_points' => 'Wonogiri, Ngadirojo, Jatisrono, Slogohimo', 'description' => 'Rute Wonogirian.'],
    ['origin' => 'Semarang', 'destination' => 'Bojonegoro', 'transit_points' => 'Gubug, Purwodadi, Blora, Cepu', 'description' => 'Rute lintas jalur tengah.'],
    ['origin' => 'Bulu', 'destination' => 'Lamongan', 'transit_points' => 'Bancar, Tambakboyo, Tuban, Babat', 'description' => 'Rute Pantura Jawa Timur.'],
    ['origin' => 'Semarang', 'destination' => 'Madiun', 'transit_points' => 'Bawen, Salatiga, Karanggede, Gemolong, Sragen, Ngawi', 'description' => 'Rute Semarang - Madiun.'],
    ['origin' => 'Maospati', 'destination' => 'Ponorogo', 'transit_points' => 'Magetan', 'description' => 'Rute Mataraman (Ponorogo).'],
    ['origin' => 'Banyumanik', 'destination' => 'Jogja', 'transit_points' => 'Bawen, Salatiga, Boyolali, Kartosuro, Klaten, Prambanan', 'description' => 'Rute Jogja - Semarang.'],

    // Rute Pantura & Muria Raya
    ['origin' => 'Brebes', 'destination' => 'Banyuputih', 'transit_points' => 'Tegal, Slawi, Pemalang, Pekalongan, Kajen', 'description' => 'Rute Pantura Barat.'],
    ['origin' => 'Juwana', 'destination' => 'Bojonegoro', 'transit_points' => 'Rembang, Lasem, Pamotan, Sale, Karas, Jatirogo', 'description' => 'Rute perbatasan Jawa Tengah - Jawa Timur.'],
    ['origin' => 'Semarang', 'destination' => 'Kelet', 'transit_points' => 'Demak, Kudus, Jepara, Bangsri', 'description' => 'Rute Muria Raya (Jepara).'],
    ['origin' => 'Semarang', 'destination' => 'Tayu', 'transit_points' => 'Demak, Kudus, Pati', 'description' => 'Rute Muria Raya (Tayu).'],
    ['origin' => 'Semarang', 'destination' => 'Sukolilo', 'transit_points' => 'Demak, Kudus, Pati, Kayen', 'description' => 'Rute Muria Raya (Sukolilo).'],

    // Rute Madura & Malang
    ['origin' => 'Suramadu', 'destination' => 'Sumenep', 'transit_points' => 'Bangkalan, Tanah Merah, Galis, Blega, Sampang, Pamekasan', 'description' => 'Rute lintas Madura.'],
    ['origin' => 'Surabaya', 'destination' => 'Karangkates', 'transit_points' => 'Malang, Dampit', 'description' => 'Rute Malang Selatan.'],

    // Opsional: Tambahkan Rute dari Agen Cikampek untuk keperluan demo sistem
    ['origin' => 'Cikampek', 'destination' => 'Solo', 'transit_points' => 'Brebes, Tegal, Pemalang, Pekalongan, Semarang', 'description' => 'Rute keberangkatan dari agen wilayah Cikampek.'],

])->map(function (array $routeData) {
    return TravelRoute::updateOrCreate(
        ['origin' => $routeData['origin'], 'destination' => $routeData['destination']],
        $routeData + ['active' => true]
    );
});

       $buses = collect([
    [
        'name' => 'PO Haryanto Executive 1',
        'plate_number' => 'S 7019 UH',
        'class_type' => 'Executive',
        'seat_capacity' => 30,
        'facilities' => 'AC, Reclining Seat, Charger, WiFi', // Ini sudah ada
        'rating' => 4.8, // Tambahkan ini
        'status' => 'active'
    ],
    [
        'name' => 'PO Haryanto Luxury 2',
        'plate_number' => 'S 7020 UH',
        'class_type' => 'Luxury',
        'seat_capacity' => 28,
        'facilities' => 'AC, Toilet, Charger, WiFi', // Ini sudah ada
        'rating' => 4.9, // Tambahkan ini
        'status' => 'active'
    ],
])->map(function (array $busData) {
    return Bus::updateOrCreate(
        ['plate_number' => $busData['plate_number']],
        $busData
    );
});

        Schedule::firstOrCreate(
            ['bus_id' => $buses[0]->id, 'route_id' => $routes[0]->id, 'departure_date' => now()->addDays(1)->toDateString(), 'departure_time' => '18:00'],
            ['arrival_time' => '08:00', 'price' => 350000, 'seat_count' => 30, 'status' => 'active']
        );

        Schedule::firstOrCreate(
            ['bus_id' => $buses[1]->id, 'route_id' => $routes[1]->id, 'departure_date' => now()->addDays(2)->toDateString(), 'departure_time' => '19:00'],
            ['arrival_time' => '06:30', 'price' => 280000, 'seat_count' => 28, 'status' => 'active']
        );
    }
}
