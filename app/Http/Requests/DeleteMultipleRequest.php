<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="DeleteMultipleRequest",
 *     type="object",
 *     required={"ids"},
 *     @OA\Property(property="ids", type="array", @OA\Items(type="string", format="uuid"))
 * )
 */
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
