<?php

namespace App\Http\Resources;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Car */
class CarAvailabilityResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'registration_number' => $this->registration_number,
            'color' => $this->color,
            'model' => [
                'id' => $this->model->id,
                'manufacturer' => $this->model->manufacturer,
                'name' => $this->model->name,
                'comfort_category' => [
                    'id' => $this->model->comfortCategory->id,
                    'name' => $this->model->comfortCategory->name,
                    'level' => $this->model->comfortCategory->level,
                ],
            ],
            'driver' => [
                'id' => $this->driver->id,
                'name' => $this->driver->name,
                'phone' => $this->driver->phone,
            ],
        ];
    }
}
