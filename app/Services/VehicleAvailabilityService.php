<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Car;
use App\Models\Employee;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;

class VehicleAvailabilityService
{
    /**
     * @param  array<string, int>  $filters
     */
    public function getAvailableCars(
        Employee $employee,
        CarbonInterface $startAt,
        CarbonInterface $endAt,
        array $filters = []
    ): Collection
    {
        $allowedCategoryIds = $employee->comfortCategories()->pluck('comfort_categories.id')->all();

        if (empty($allowedCategoryIds)) {
            return new Collection();
        }

        $query = Car::query()
            ->with([
                'model.comfortCategory',
                'driver',
            ])
            ->whereHas('model', function ($query) use ($allowedCategoryIds) {
                $query->whereIn('comfort_category_id', $allowedCategoryIds);
            })
            ->whereDoesntHave('bookings', function ($query) use ($startAt, $endAt) {
                $query->where(function ($query) use ($startAt, $endAt) {
                    $query->where('start_at', '<', $endAt)
                        ->where('end_at', '>', $startAt)
                        ->where('status', '!=', BookingStatus::Cancelled->value);
                });
            });

        if (isset($filters['car_model_id'])) {
            $query->where('car_model_id', $filters['car_model_id']);
        }

        if (isset($filters['comfort_category_id'])) {
            $query->whereHas('model', function ($query) use ($filters) {
                $query->where('comfort_category_id', $filters['comfort_category_id']);
            });
        }

        return $query
            ->orderBy('registration_number')
            ->get();
    }
}
