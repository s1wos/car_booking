<?php

namespace Database\Factories;

use App\Models\ComfortCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\ComfortCategory>
 */
class ComfortCategoryFactory extends Factory
{
    protected $model = ComfortCategory::class;

    public function definition(): array
    {
        return [
            'name' => sprintf('Категория %s', $this->faker->unique()->numerify('#')),
            'level' => $this->faker->numberBetween(1, 5),
        ];
    }
}
