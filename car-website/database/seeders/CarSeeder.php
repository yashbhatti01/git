<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Car;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cars = [
            [
                'make' => 'Audi',
                'model' => 'RS7',
                'year' => 2023,
                'price' => 119000,
                'description' => 'The Audi RS7 Sportback combines breathtaking performance with everyday usability.',
                'image' => 'cars/audi-rs7.jpg',
                'features' => json_encode(['4.0L V8 Twin-Turbo', '591 HP', '0-60 mph: 3.5s', 'Quattro All-Wheel Drive'])
            ],
            [
                'make' => 'BMW',
                'model' => 'M8 Competition',
                'year' => 2023,
                'price' => 133000,
                'description' => 'The BMW M8 Competition Coupe offers extreme performance with luxury.',
                'image' => 'cars/bmw-m8.jpg',
                'features' => json_encode(['4.4L V8 Twin-Turbo', '617 HP', '0-60 mph: 3.0s', 'xDrive All-Wheel Drive'])
            ],
            [
                'make' => 'Mercedes-Benz',
                'model' => 'AMG GT',
                'year' => 2023,
                'price' => 129000,
                'description' => 'The Mercedes-AMG GT 4-Door Coupe delivers sports car performance with practicality.',
                'image' => 'cars/mercedes-amg-gt.jpg',
                'features' => json_encode(['4.0L V8 Biturbo', '577 HP', '0-60 mph: 3.3s', 'AMG Performance 4MATIC+'])
            ]
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
