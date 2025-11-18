<?php

namespace App\Services\WozValue;

use Illuminate\Support\Facades\Http;

class MatrixianService
{
    public static function wozValue($postal_code, $house_number)
    {
        $url = 'https://api.matrixian.com/v1/woz-value';
        $response = Http::withHeaders([
            'Authorization' => 'Bearer token_matrixian',
        ])->get($url . '?postalCode=' . $postal_code . '&houseNumber=' . $house_number);
        return $response;
    }
}
