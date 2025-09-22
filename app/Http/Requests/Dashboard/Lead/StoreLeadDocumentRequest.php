<?php

namespace App\Http\Requests\Dashboard\Lead;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class StoreLeadDocumentRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category' => ['required', 'string', Rule::in(['photo', 'document', 'inspection'])],
            'title' => ['required', 'string', 'max:255'],
            'documents' => ['required', 'array'],
            'documents.*' => ['file', 'max:2048', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx'],
        ];
    }
}
