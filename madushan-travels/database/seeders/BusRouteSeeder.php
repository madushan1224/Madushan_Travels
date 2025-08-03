<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BusRoute;

class BusRouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $routes = [
            [
                'bus_number' => 'H01',
                'route' => 'Colombo - Galle',
                'departure_time' => '06:00 AM',
                'arrival_time' => '08:00 AM',
                'highway' => 'Southern Expressway (E01)',
                'frequency' => 'Everyday',
                'total_seats' => 40,
                'price_per_seat' => 500.00,
                'active' => true
            ],
            [
                'bus_number' => 'H02',
                'route' => 'Colombo - Matara',
                'departure_time' => '07:30 AM',
                'arrival_time' => '10:30 AM',
                'highway' => 'Southern Expressway (E01)',
                'frequency' => 'Everyday',
                'total_seats' => 45,
                'price_per_seat' => 750.00,
                'active' => true
            ],
            [
                'bus_number' => 'H03',
                'route' => 'Colombo - Kurunegala',
                'departure_time' => '08:00 AM',
                'arrival_time' => '09:45 AM',
                'highway' => 'Colombo-Katunayake Expressway (E03)',
                'frequency' => 'Everyday',
                'total_seats' => 50,
                'price_per_seat' => 400.00,
                'active' => true
            ],
            [
                'bus_number' => 'H04',
                'route' => 'Colombo - Kandy',
                'departure_time' => '09:00 AM',
                'arrival_time' => '11:30 AM',
                'highway' => 'Central Expressway (E04)',
                'frequency' => 'Everyday',
                'total_seats' => 35,
                'price_per_seat' => 600.00,
                'active' => true
            ],
            [
                'bus_number' => 'H05',
                'route' => 'Colombo - Hambantota',
                'departure_time' => '10:00 AM',
                'arrival_time' => '01:30 PM',
                'highway' => 'Southern Expressway (E01)',
                'frequency' => 'Mon, Wed, Fri',
                'total_seats' => 30,
                'price_per_seat' => 900.00,
                'active' => true
            ],
            [
                'bus_number' => 'H06',
                'route' => 'Galle - Colombo',
                'departure_time' => '02:00 PM',
                'arrival_time' => '04:00 PM',
                'highway' => 'Southern Expressway (E01)',
                'frequency' => 'Everyday',
                'total_seats' => 40,
                'price_per_seat' => 500.00,
                'active' => true
            ],
            [
                'bus_number' => 'H07',
                'route' => 'Matara - Colombo',
                'departure_time' => '03:00 PM',
                'arrival_time' => '06:00 PM',
                'highway' => 'Southern Expressway (E01)',
                'frequency' => 'Everyday',
                'total_seats' => 45,
                'price_per_seat' => 750.00,
                'active' => true
            ],
            [
                'bus_number' => 'H08',
                'route' => 'Kurunegala - Colombo',
                'departure_time' => '04:00 PM',
                'arrival_time' => '05:45 PM',
                'highway' => 'Colombo-Katunayake Expressway (E03)',
                'frequency' => 'Everyday',
                'total_seats' => 50,
                'price_per_seat' => 400.00,
                'active' => true
            ],
            [
                'bus_number' => 'H09',
                'route' => 'Kandy - Colombo',
                'departure_time' => '05:00 PM',
                'arrival_time' => '07:30 PM',
                'highway' => 'Central Expressway (E04)',
                'frequency' => 'Everyday',
                'total_seats' => 35,
                'price_per_seat' => 600.00,
                'active' => true
            ],
            [
                'bus_number' => 'H10',
                'route' => 'Matara - Galle',
                'departure_time' => '06:00 PM',
                'arrival_time' => '07:00 PM',
                'highway' => 'Southern Expressway (E01)',
                'frequency' => 'Everyday',
                'total_seats' => 30,
                'price_per_seat' => 300.00,
                'active' => true
            ]
        ];

        foreach ($routes as $route) {
            BusRoute::create($route);
        }
    }
}
