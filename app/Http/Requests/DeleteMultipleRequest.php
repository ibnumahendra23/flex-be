<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;

class DeleteMultipleRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => 'required|array',
            'ids.*' => 'uuid',
        ];
    }

}
