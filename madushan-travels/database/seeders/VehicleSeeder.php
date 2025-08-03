<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            // Vans
            [
                'name' => 'Luxury VAN',
                'type' => 'van',
                'category' => 'luxury',
                'model' => 'Toyota KDH',
                'capacity' => 8,
                'description' => 'Comfortable long-distance travel with 8 passengers.',
                'image' => 'kdh.png',
                'price_per_day' => 15000.00,
                'available' => true
            ],
            [
                'name' => 'Semi Luxury Van',
                'type' => 'van',
                'category' => 'semi-luxury',
                'model' => 'Toyota Dolphine',
                'capacity' => 11,
                'description' => 'Comfortable long-distance travel with 11 passengers.',
                'image' => 'dolphine.jpg',
                'price_per_day' => 12000.00,
                'available' => true
            ],
            [
                'name' => 'Semi-Luxury Van',
                'type' => 'van',
                'category' => 'semi-luxury',
                'model' => 'Nissan Caravan',
                'capacity' => 11,
                'description' => 'Comfortable long-distance travel with 11 passengers.',
                'image' => 'caravan.jpg',
                'price_per_day' => 11000.00,
                'available' => true
            ],

            // Buses
            [
                'name' => 'Luxury Bus',
                'type' => 'bus',
                'category' => 'luxury',
                'model' => 'Luxury Bus',
                'capacity' => 41,
                'description' => 'Comfortable long-distance travel with 41 passengers.',
                'image' => 'l-bus.png',
                'price_per_day' => 25000.00,
                'available' => true
            ],
            [
                'name' => 'Semi-Luxury Bus',
                'type' => 'bus',
                'category' => 'semi-luxury',
                'model' => 'Toyota Coaster',
                'capacity' => 30,
                'description' => 'Comfortable long-distance travel with 30 passengers with A/C.',
                'image' => 'couster.jpg',
                'price_per_day' => 20000.00,
                'available' => true
            ],
            [
                'name' => 'Semi-Luxury Bus',
                'type' => 'bus',
                'category' => 'semi-luxury',
                'model' => 'Mitsubishi Fuso',
                'capacity' => 29,
                'description' => 'Comfortable long-distance travel with 29 passengers with A/C.',
                'image' => 'fuso.jpg',
                'price_per_day' => 18000.00,
                'available' => true
            ],

            // SUVs
            [
                'name' => 'Luxury SUV',
                'type' => 'suv',
                'category' => 'luxury',
                'model' => 'Toyota Prado',
                'capacity' => 5,
                'description' => 'Comfortable long-distance travel with 5 passengers.',
                'image' => 'prado.jpg',
                'price_per_day' => 8000.00,
                'available' => true
            ],
            [
                'name' => 'Luxury SUV',
                'type' => 'suv',
                'category' => 'luxury',
                'model' => 'Mitsubishi Outlander',
                'capacity' => 5,
                'description' => 'Comfortable long-distance travel with 5 passengers.',
                'image' => 'outlander.jpg',
                'price_per_day' => 7500.00,
                'available' => true
            ],
            [
                'name' => 'Semi-Luxury SUV',
                'type' => 'suv',
                'category' => 'semi-luxury',
                'model' => 'Honda Vezel',
                'capacity' => 5,
                'description' => 'Comfortable long-distance travel with 5 passengers.',
                'image' => 'vezal.jpg',
                'price_per_day' => 6000.00,
                'available' => true
            ],

            // Cars
            [
                'name' => 'Luxury Car',
                'type' => 'car',
                'category' => 'luxury',
                'model' => 'BMW 318i',
                'capacity' => 5,
                'description' => 'Comfortable long-distance travel with 5 passengers.',
                'image' => 'bmw.jpg',
                'price_per_day' => 5000.00,
                'available' => true
            ],
            [
                'name' => 'Luxury Car',
                'type' => 'car',
                'category' => 'luxury',
                'model' => 'Toyota Prius',
                'capacity' => 5,
                'description' => 'Comfortable long-distance travel with 5 passengers.',
                'image' => 'prius.jpg',
                'price_per_day' => 4500.00,
                'available' => true
            ],
            [
                'name' => 'Semi-Luxury Car',
                'type' => 'car',
                'category' => 'semi-luxury',
                'model' => 'Suzuki Alto',
                'capacity' => 5,
                'description' => 'Comfortable long-distance travel with 5 passengers.',
                'image' => 'alto.jpg',
                'price_per_day' => 3000.00,
                'available' => true
            ]
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
