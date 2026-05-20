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
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ADMIN & USER
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | BUS
        |--------------------------------------------------------------------------
        */

        $buses = collect([

            [
                'name' => 'PO Haryanto Executive',
                'plate_number' => 'S 7019 UH',
                'class_type' => 'Executive',
                'seat_capacity' => 30,
                'facilities' => 'AC, Reclining Seat, Charger',
                'status' => 'active'
            ],

            [
                'name' => 'PO Haryanto Luxury',
                'plate_number' => 'S 7020 UH',
                'class_type' => 'Luxury',
                'seat_capacity' => 28,
                'facilities' => 'AC, Toilet, Charger',
                'status' => 'active'
            ],

        ])->map(function ($bus) {

            return Bus::updateOrCreate(
                ['plate_number' => $bus['plate_number']],
                $bus
            );

        });

        /*
        |--------------------------------------------------------------------------
        | ROUTE
        |--------------------------------------------------------------------------
        */

        $routes = collect([

            [
                'origin' => 'Surabaya',
                'destination' => 'Denpasar',
                'transit_points' => 'Pasuruan, Probolinggo, Situbondo, Banyuwangi',
                'description' => 'Rute utama lintas Bali.'
            ],

            [
                'origin' => 'Solo',
                'destination' => 'Purwantoro',
                'transit_points' => 'Wonogiri, Ngadirojo, Jatisrono, Slogohimo',
                'description' => 'Rute Wonogiri.'
            ],

            [
                'origin' => 'Semarang',
                'destination' => 'Bojonegoro',
                'transit_points' => 'Gubug, Purwodadi, Blora, Cepu',
                'description' => 'Rute jalur tengah.'
            ],

            [
                'origin' => 'Bulu',
                'destination' => 'Lamongan',
                'transit_points' => 'Bancar, Tambakboyo, Tuban, Babat',
                'description' => 'Rute Pantura Jawa Timur.'
            ],

            [
                'origin' => 'Semarang',
                'destination' => 'Madiun',
                'transit_points' => 'Bawen, Salatiga, Sragen, Ngawi',
                'description' => 'Rute Semarang - Madiun.'
            ],

            [
                'origin' => 'Maospati',
                'destination' => 'Ponorogo',
                'transit_points' => 'Magetan',
                'description' => 'Rute Mataraman.'
            ],

            [
                'origin' => 'Banyumanik',
                'destination' => 'Jogja',
                'transit_points' => 'Bawen, Boyolali, Klaten',
                'description' => 'Rute Jogja.'
            ],

            [
                'origin' => 'Brebes',
                'destination' => 'Banyuputih',
                'transit_points' => 'Tegal, Pemalang, Pekalongan',
                'description' => 'Rute Pantura Barat.'
            ],

            [
                'origin' => 'Juwana',
                'destination' => 'Bojonegoro',
                'transit_points' => 'Rembang, Lasem, Sale',
                'description' => 'Rute Jawa Tengah - Jawa Timur.'
            ],

            [
                'origin' => 'Semarang',
                'destination' => 'Kelet',
                'transit_points' => 'Demak, Kudus, Jepara',
                'description' => 'Rute Muria Raya.'
            ],

            [
                'origin' => 'Semarang',
                'destination' => 'Tayu',
                'transit_points' => 'Demak, Kudus, Pati',
                'description' => 'Rute Tayu.'
            ],

            [
                'origin' => 'Semarang',
                'destination' => 'Sukolilo',
                'transit_points' => 'Demak, Kudus, Kayen',
                'description' => 'Rute Sukolilo.'
            ],

            [
                'origin' => 'Suramadu',
                'destination' => 'Sumenep',
                'transit_points' => 'Bangkalan, Sampang, Pamekasan',
                'description' => 'Rute Madura.'
            ],

            [
                'origin' => 'Surabaya',
                'destination' => 'Karangkates',
                'transit_points' => 'Malang, Dampit',
                'description' => 'Rute Malang Selatan.'
            ],

        ])->map(function ($route) {

            return TravelRoute::updateOrCreate(
                [
                    'origin' => $route['origin'],
                    'destination' => $route['destination']
                ],
                $route + ['active' => true]
            );

        });

        /*
        |--------------------------------------------------------------------------
        | SCHEDULE
        |--------------------------------------------------------------------------
        */

        foreach ($routes as $index => $route) {

            Schedule::updateOrCreate(

                [
                    'route_id' => $route->id,
                ],

                [
                    'bus_id' => $buses[$index % 2]->id,
                    'departure_date' => now()->addDays(rand(1, 10))->toDateString(),
                    'departure_time' => '18:00',
                    'arrival_time' => '06:00',
                    'price' => rand(180000, 450000),
                    'seat_count' => 30,
                    'status' => 'active',
                ]

            );

        }
    }
}