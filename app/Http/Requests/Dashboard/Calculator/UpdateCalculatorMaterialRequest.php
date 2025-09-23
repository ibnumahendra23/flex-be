<?php

namespace App\Http\Requests\Dashboard\Calculator;

use App\Enums\CalculatorMaterialCategoryEnum;
use App\Enums\CalculatorMaterialTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCalculatorMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'material' => ['nullable', 'string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', Rule::enum(CalculatorMaterialCategoryEnum::class)],
            'type' => ['nullable', Rule::enum(CalculatorMaterialTypeEnum::class)],
            'cogs' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
