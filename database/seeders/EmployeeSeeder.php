<?php

namespace Database\Seeders;

use App\Models\ComfortCategory;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $position = Position::query()->firstOrCreate(
            ['slug' => 'office-manager'],
            ['name' => 'Офис-менеджер']
        );

        $categories = ComfortCategory::query()
            ->whereIn('level', [1, 2])
            ->pluck('id');

        if ($categories->isNotEmpty()) {
            $position->comfortCategories()->syncWithoutDetaching($categories->all());
        }

        Employee::query()->updateOrCreate(
            ['email' => 'demo.employee@example.com'],
            [
                'position_id' => $position->id,
                'name' => 'Демо',
                'phone' => '79991234567',
                'password' => Hash::make('password'),
            ]
        );
    }
}
