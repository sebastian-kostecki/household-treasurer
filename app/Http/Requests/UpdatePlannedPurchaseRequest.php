<?php

namespace App\Http\Requests;

use App\Concerns\PlannedPurchaseValidationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePlannedPurchaseRequest extends FormRequest
{
    use PlannedPurchaseValidationRules;

    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('planned_purchase')) ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->plannedPurchaseRules();
    }
}
