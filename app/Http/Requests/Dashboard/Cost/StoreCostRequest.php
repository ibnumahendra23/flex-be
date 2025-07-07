<?php

namespace App\Http\Requests\Dashboard\Cost;

use App\Enums\CostStatusEnum;
use App\Enums\CostTypeMaterialEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'project_id' => ['nullable', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::enum(CostTypeMaterialEnum::class)],
            'amount' => ['required', 'numeric', 'min:0'],
            'percentage' => ['nullable', 'numeric', 'min:0'],
            'vat_amount' => ['nullable', 'numeric', 'min:0'],
            'total_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', Rule::enum(CostStatusEnum::class)],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:255'],
        ];
    }
}