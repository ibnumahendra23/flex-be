<?php

namespace App\Http\Requests\Dashboard\Project;

use App\Enums\ProjectStatusEnum;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * @OA\Schema(
 *     schema="StoreProjectRequest",
 *     type="object",
 *     required={"name", "status"},
 *     @OA\Property(property="name", type="string", example="New Project"),
 *     @OA\Property(property="description", type="string", example="This is a new project."),
 *     @OA\Property(property="status", type="string", enum={"active", "inactive"}, example="active")
 * )
 */
class StoreProjectRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['string', 'nullable'],
            'status' => ['required', Rule::enum(ProjectStatusEnum::class)],
            'start_date' => ['date', 'required'],
            'budget' => ['required', 'numeric', 'min:0'],
            'profit' => ['nullable', 'numeric', 'min:0'],

            'address.*' => ['array', 'required', 'min:1'],
            'address.street' => ['required', 'string', 'max:255'],
            'address.postal_code' => ['required', 'string', 'max:10'],
            'address.house_number' => ['required', 'string', 'max:10'],
            'address.house_number_addition' => ['nullable', 'string', 'max:10'],
            'address.city' => ['required', 'string', 'max:255'],
            'address.province' => ['required', 'string', 'max:255'],

            'leads' => ['array', 'required', 'min:1'],
            'quotes' => ['array', 'nullable'],
            'agreements' => ['array', 'nullable'],
            'invoices' => ['array', 'nullable'],
            'staffs' => ['array', 'nullable'],
            'materials' => ['array', 'nullable'],
            'transports' => ['array', 'nullable'],
            'photos' => ['array', 'nullable'],
        ];
    }
}
