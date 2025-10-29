<?php

namespace App\Http\Resources\Auth;

use App\Http\Resources\BaseResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Laravel\Sanctum\NewAccessToken;

/**
 * @OA\Schema(
 *     schema="NewAccessTokenResource",
 *     type="object",
 *     @OA\Property(property="token", type="string", example="1|abcdef..."),
 *     @OA\Property(property="expires_at", type="string", format="date-time", example="2025-06-03T12:00:00Z"),
 *     @OA\Property(property="has_main_company", type="boolean", example=true)
 * )
 */
class NewAccessTokenResource extends BaseResource
{
    /**
     * Current resource.
     *
     * @var NewAccessToken
     */
    public $resource;

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array<string, null|Carbon|string>
     */
    public function toArray(Request $request): array
    {
        $user = $this->resource->accessToken->tokenable;

        return [
            'acc'     => $user->getAccess(),
            'token'      => $this->resource->plainTextToken,
            'expires_at' => $this->resource->accessToken->expires_at,
        ];
    }
}
