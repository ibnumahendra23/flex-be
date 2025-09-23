<?php

namespace App\Http\Requests\Dashboard\Calculator;

use App\Enums\CalculatorMaterialCategoryEnum;
use App\Enums\CalculatorMaterialTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCalculatorMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'material' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::enum(CalculatorMaterialCategoryEnum::class)],
            'type' => ['required', Rule::enum(CalculatorMaterialTypeEnum::class)],
            'cogs' => ['required', 'numeric', 'min:0'],
        ];
    }
}
