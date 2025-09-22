<?php

namespace App\Http\Requests\Dashboard\Calculator;

use App\Enums\AgreementStatusEnum;
use App\Enums\AgreementPaymentMethodEnum;
use App\Enums\CalculatorMaterialUnitEnum;
use App\Enums\CalculatorTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCalculatorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'date' => ['required', 'date'],
            'type' => ['required', Rule::enum(CalculatorTypeEnum::class)],
            'complexity' => ['nullable', Rule::in(['simple', 'average', 'complex'])],
            'area' => ['required', 'numeric', 'min:0'],
            'vat_amount' => ['required', 'numeric', 'min:0', 'max:100'],
            'profit_margin' => ['nullable', 'numeric', 'min:0'],
            'total_amount' => ['required', 'numeric', 'min:0'],

            'materials' => ['nullable', 'array'],
            'materials.*.material' => ['required', 'string', 'max:255'],
            'materials.*.unit' => ['required', Rule::enum(CalculatorMaterialUnitEnum::class)],
            'materials.*.quantity' => ['required', 'integer', 'min:1'],
            'materials.*.price_per_unit' => ['required', 'numeric', 'min:0'],
            'materials.*.total_price' => ['required', 'numeric', 'min:0'],

            'material_rates' => ['nullable', 'array'],
            'material_rates.*.material' => ['required', 'string', 'max:255'],
            'material_rates.*.price_per_day' => ['required', 'numeric', 'min:0'],
            'material_rates.*.days' => ['required', 'numeric', 'min:0'],
            'material_rates.*.total_price' => ['required', 'numeric', 'min:0'],

            'others' => ['nullable', 'array'],
            'others.*.description' => ['required', 'string', 'max:1000'],
            'others.*.costs' => ['required', 'numeric', 'min:0'],
        ];
    }
}