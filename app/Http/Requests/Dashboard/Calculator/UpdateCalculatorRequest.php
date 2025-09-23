<?php

namespace App\Http\Requests\Dashboard\Calculator;

use App\Enums\CalculatorTypeEnum;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateCalculatorRequest extends BaseRequest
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
        ];
    }
}
