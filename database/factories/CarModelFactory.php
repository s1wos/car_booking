<?php

namespace Database\Factories;

use App\Models\CarModel;
use App\Models\ComfortCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\CarModel>
 */
class CarModelFactory extends Factory
{
    protected $model = CarModel::class;

    public function definition(): array
    {
        return [
            'manufacturer' => $this->faker->company(),
            'name' => $this->faker->unique()->word(),
            'comfort_category_id' => ComfortCategory::factory(),
        ];
    }
}
