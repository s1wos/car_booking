<?php

namespace Database\Seeders;

use App\Models\CarModel;
use App\Models\ComfortCategory;
use Illuminate\Database\Seeder;

class CarModelSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'first' => ComfortCategory::query()->updateOrCreate(
                ['name' => 'Первая'],
                ['level' => 1],
            ),
            'second' => ComfortCategory::query()->updateOrCreate(
                ['name' => 'Вторая'],
                ['level' => 2],
            ),
            'third' => ComfortCategory::query()->updateOrCreate(
                ['name' => 'Третья'],
                ['level' => 3],
            ),
        ];

        $models = [
            ['manufacturer' => 'Toyota', 'name' => 'Camry', 'category' => 'second'],
            ['manufacturer' => 'Hyundai', 'name' => 'Sonata', 'category' => 'second'],
            ['manufacturer' => 'Mercedes-Benz', 'name' => 'E 200', 'category' => 'first'],
            ['manufacturer' => 'Skoda', 'name' => 'Octavia', 'category' => 'third'],
            ['manufacturer' => 'Volkswagen', 'name' => 'Passat', 'category' => 'second'],
        ];

        foreach ($models as $data) {
            if (CarModel::query()
                ->where('manufacturer', $data['manufacturer'])
                ->where('name', $data['name'])
                ->exists()) {
                continue;
            }

            CarModel::factory()
                ->for($categories[$data['category']], 'comfortCategory')
                ->create([
                    'manufacturer' => $data['manufacturer'],
                    'name' => $data['name'],
                ]);
        }
    }
}
