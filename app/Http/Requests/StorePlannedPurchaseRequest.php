<?php

namespace App\Http\Requests;

use App\Concerns\PlannedPurchaseValidationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePlannedPurchaseRequest extends FormRequest
{
    use PlannedPurchaseValidationRules;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->plannedPurchaseRules();
    }
}
