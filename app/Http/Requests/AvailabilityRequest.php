<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AvailabilityRequest extends FormRequest
{
    private ?Employee $employee = null;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => [
                Rule::requiredIf(fn () => $this->user() === null),
                'integer',
                'exists:employees,id',
            ],
            'start_at' => ['required', 'date', 'after:now'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'car_model_id' => ['nullable', 'integer', 'exists:car_models,id'],
            'comfort_category_id' => ['nullable', 'integer', 'exists:comfort_categories,id'],
        ];
    }

    public function startAt(): CarbonImmutable
    {
        return CarbonImmutable::parse($this->validated('start_at'));
    }

    public function endAt(): CarbonImmutable
    {
        return CarbonImmutable::parse($this->validated('end_at'));
    }

    /**
     * @return array<string, int>
     */
    public function filters(): array
    {
        $filters = $this->safe()->only(['car_model_id', 'comfort_category_id']);

        $filters = array_filter($filters, static fn ($value) => $value !== null);

        return array_map('intval', $filters);
    }

    public function employee(): Employee
    {
        if ($this->user() instanceof Employee) {
            return $this->user();
        }

        if ($this->employee === null) {
            $this->employee = Employee::query()->findOrFail($this->validated('employee_id'));
        }

        return $this->employee;
    }
}
