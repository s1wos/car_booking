<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AvailabilityRequest;
use App\Http\Resources\CarAvailabilityResource;
use App\Services\VehicleAvailabilityService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class VehicleAvailabilityController extends Controller
{
    public function __construct(private readonly VehicleAvailabilityService $service)
    {
    }

    public function __invoke(AvailabilityRequest $request): AnonymousResourceCollection
    {
        $cars = $this->service->getAvailableCars(
            $request->employee(),
            $request->startAt(),
            $request->endAt(),
            $request->filters()
        );

        return CarAvailabilityResource::collection($cars);
    }
}
