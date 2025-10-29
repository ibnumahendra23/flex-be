<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class OpenAiLeadService
{
    public function getAnalyzeOfLead($postal_code, $house_number)
    {
        $prompt = <<<PROMPT
        Search for the latest WOZ-waarde data for the following address:
        Postcode: {{$postal_code}}
        House number: {{$house_number}}

        Display results from WOZ-waardeloket (the official Dutch government source). The information I need is house type, house size, year of construction, address, property valuation, and annual gross salary
        PROMPT;

        $response = OpenAI::responses()->create([
            'model' => 'gpt-4o',
            'temperature' => 0.4,
            'input' => [
                [
                    'role' => 'system',
                    'content' => 'kamu adalah surveyor provesional di negara belanda, tugas kamu adalah mencari informasi berdasarkan alamat rumah yang di berikan user, output harus sesuai dengan example, dan jangan ditambahkan kata kata lagi, data yang kamu tampilkan harus sesuai berdasarkan WOZ-waardeloket (the official Dutch government source)
                    {
            "woz_value": 267.000,
            "property_type": "apartment",
            "property_size": 100,
            "construction_year": 2010,
            "address": "123 Main St, Anytown, USA",
            "valuation_date": "2023-01-01",
            "gross_annual_salary": 50000
        }
            jangan menggunakan ```json',
                ],
                [
                    'role' => 'user',
                    'content' => $prompt,
                ]
            ]
        ]);
        return $response->output[0]['content'][0]['text'];
    }
}
