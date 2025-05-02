<?php

namespace App\Http\Requests;

use App\Exceptions\TranslatableException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Lang;

abstract class BaseRequest extends FormRequest
{
    protected function failedValidation(Validator $validator)
    {
        throw new TranslatableException(
            422,
            $validator->errors()->toArray(),
            __('validation.failed')
        );
    }
}
