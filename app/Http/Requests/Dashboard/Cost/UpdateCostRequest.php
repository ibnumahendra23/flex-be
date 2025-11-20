<?php

namespace App\Http\Requests\Dashboard\Cost;

use App\Enums\CostStatusEnum;
use App\Enums\CostTypeMaterialEnum;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateCostRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'project_id' => ['nullable', 'string', 'max:255'],
            'company' => ['sometimes', 'string', 'max:255'],
            'due_date' => ['sometimes', 'date'],
            'description' => ['sometimes', 'string', 'max:255'],
            'type' => ['sometimes', Rule::enum(CostTypeMaterialEnum::class)],
            'amount' => ['sometimes', 'numeric', 'min:0'],
            'percentage' => ['nullable', 'numeric', 'min:0'],
            'vat_amount' => ['nullable', 'numeric', 'min:0'],
            'total_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'status' => ['sometimes', Rule::enum(CostStatusEnum::class)],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:255'],
        ];
    }
}