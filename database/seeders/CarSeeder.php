<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarModel;
use App\Models\Driver;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $cars = [
            [
                'model' => ['manufacturer' => 'Toyota', 'name' => 'Camry'],
                'driver' => ['name' => 'Иван Петров', 'phone' => '79001234567'],
                'registration_number' => 'А123ВС799',
                'color' => 'Белый',
            ],
            [
                'model' => ['manufacturer' => 'Hyundai', 'name' => 'Sonata'],
                'driver' => ['name' => 'Алексей Смирнов', 'phone' => '79001234567'],
                'registration_number' => 'В456ЕК777',
                'color' => 'Серый',
            ],
            [
                'model' => ['manufacturer' => 'Mercedes-Benz', 'name' => 'E 200'],
                'driver' => ['name' => 'Дмитрий Орлов', 'phone' => '79001234567'],
                'registration_number' => 'Е789РТ750',
                'color' => 'Черный',
            ],
            [
                'model' => ['manufacturer' => 'Skoda', 'name' => 'Octavia'],
                'driver' => ['name' => 'Сергей Кузнецов', 'phone' => '79001234567'],
                'registration_number' => 'К012МО197',
                'color' => 'Синий',
            ],
            [
                'model' => ['manufacturer' => 'Volkswagen', 'name' => 'Passat'],
                'driver' => ['name' => 'Антон Волков', 'phone' => '79001234567'],
                'registration_number' => 'М345ХУ790',
                'color' => 'Белый',
            ],
        ];

        foreach ($cars as $data) {
            $model = CarModel::query()
                ->where('manufacturer', $data['model']['manufacturer'])
                ->where('name', $data['model']['name'])
                ->first();

            if ($model === null) {
                continue;
            }

            $driver = Driver::query()->updateOrCreate(
                ['name' => $data['driver']['name']],
                ['phone' => $data['driver']['phone']]
            );

            Car::query()->updateOrCreate(
                ['registration_number' => $data['registration_number']],
                [
                    'car_model_id' => $model->id,
                    'driver_id' => $driver->id,
                    'color' => $data['color'],
                ]
            );
        }
    }
}
