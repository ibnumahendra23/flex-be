<?php

namespace App\Services\WozValue;

use Illuminate\Support\Facades\Http;

class AltumService
{
    public static function wozValue($postal_code, $house_number)
    {
        $url = 'https://api.altum.ai/woz';
        $response = Http::withHeaders([
            'x-api-key' => 'HnJv55L3Lj3dt6F6eAICu9ghsGCszRcR37Arm6oI',
        ])->post($url, [
            'postal_code' => $postal_code,
            'house_number' => $house_number,
        ]);
        return $response;
    }
}
