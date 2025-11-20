<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Http\Resources\Auth\UserResource;
use App\Http\Resources\BaseResource;


/**
 * @OA\Schema(
 *     schema="CompanyResource",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Acme Inc."),
 *     @OA\Property(property="phone", type="string", example="+1234567890"),
 *     @OA\Property(property="email", type="string", example="info@acme.com"),
 *     @OA\Property(property="description", type="string", example="A company description."),
 *     @OA\Property(property="vat_number", type="string", example="NL123456789B01"),
 *     @OA\Property(property="kvk_number", type="string", example="12345678"),
 *     @OA\Property(property="website", type="string", example="https://acme.com"),
 *     @OA\Property(property="logo_url", type="string", example="https://acme.com/logo.png"),
 *     @OA\Property(property="status", type="string", example="active"),
 *     @OA\Property(property="address", type="object"),
 *     @OA\Property(property="users", type="array", @OA\Items(type="object")),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class CompanyResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name ?? '-',
            'phone' => $this->phone ?? '-',
            'email' => $this->email ?? '-',
            'description' => $this->description ?? '-',
            'vat_number' => $this->vat_number ?? '-',
            'kvk_number' => $this->kvk_number ?? '-',
            'website' => $this->website ?? '-',
            'logo_url' => $this->logo_url ?? null,
            'status' => $this->status,
            'address' => $this->whenLoaded('company_addresses'),
            'latest_address' => $this->whenLoaded('latest_address'),
            'users' => UserResource::collection(
                $this->whenLoaded('users')
            ),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
