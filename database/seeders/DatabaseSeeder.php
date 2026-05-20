<?php

namespace Database\Seeders;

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
        // 1. Pembuatan Akun Demo Admin & User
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

        // 2. Pembuatan Data Seluruh Rute PO Haryanto
        $routesData = collect([
            // Rute Utama
            ['origin' => 'Surabaya', 'destination' => 'Denpasar', 'transit_points' => 'Pasuruan, Probolinggo, Situbondo, Banyuwangi', 'description' => 'Rute utama Surabaya ke Denpasar lintas Bali.'],
            ['origin' => 'Denpasar', 'destination' => 'Surabaya', 'transit_points' => 'Banyuwangi, Situbondo, Probolinggo, Pasuruan', 'description' => 'Rute balik Denpasar ke Surabaya lintas Bali.'],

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

            // Opsional: Rute Agen Cikampek untuk keperluan demo sistem
            ['origin' => 'Cikampek', 'destination' => 'Solo', 'transit_points' => 'Brebes, Tegal, Pemalang, Pekalongan, Semarang', 'description' => 'Rute keberangkatan dari agen wilayah Cikampek.'],
        ]);

        // Masukkan data rute ke database dan tampung hasilnya dalam bentuk collection model
        $createdRoutes = $routesData->map(function (array $routeData) {
            return TravelRoute::updateOrCreate(
                ['origin' => $routeData['origin'], 'destination' => $routeData['destination']],
                $routeData + ['active' => true]
            );
        });

        // 3. Pembuatan Data Armada Bus
        $busesData = collect([
            [
                'name' => 'PO Haryanto Executive 1',
                'plate_number' => 'S 7019 UH',
                'class_type' => 'Executive',
                'seat_capacity' => 30,
                'facilities' => 'AC, Reclining Seat, Charger, WiFi',
                'rating' => 4.8,
                'status' => 'active'
            ],
            [
                'name' => 'PO Haryanto Luxury 2',
                'plate_number' => 'S 7020 UH',
                'class_type' => 'Luxury',
                'seat_capacity' => 28,
                'facilities' => 'AC, Toilet, Charger, WiFi',
                'rating' => 4.9,
                'status' => 'active'
            ],
        ]);

        $createdBuses = $busesData->map(function (array $busData) {
            return Bus::updateOrCreate(
                ['plate_number' => $busData['plate_number']],
                $busData
            );
        });

        // 4. Pembuatan Jadwal Keberangkatan Otomatis untuk SEMUA Rute di atas
        // Looping semua rute yang sudah terdaftar agar punya jadwal masing-masing
        foreach ($createdRoutes as $index => $route) {
            // Selang-seling menggunakan bus Executive (0) dan Luxury (1) biar bervariasi
            $selectedBus = ($index % 2 === 0) ? $createdBuses[0] : $createdBuses[1];

            // Atur tanggal acak (ada yang berangkat besok, lusa, sampai 4 hari ke depan)
            $daysInFuture = ($index % 4) + 1;

            // Atur variasi jam dan harga agar terlihat dinamis di web
            $jamKeberangkatan = ($index % 2 === 0) ? '07:00' : '19:00';
            $jamKedatangan = ($index % 2 === 0) ? '15:30' : '05:45';
            $hargaTiket = ($selectedBus->class_type === 'Luxury') ? 320000 : 250000;

            Schedule::updateOrCreate(
                [
                    'bus_id' => $selectedBus->id,
                    'route_id' => $route->id,
                    'departure_date' => now()->addDays($daysInFuture)->toDateString(),
                    'departure_time' => $jamKeberangkatan
                ],
                [
                    'arrival_time' => $jamKedatangan,
                    'price' => $hargaTiket,
                    'seat_count' => $selectedBus->seat_capacity,
                    'status' => 'active'
                ]
            );
        }
    }
}
