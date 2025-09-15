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

        Display results from WOZ-waardeloket (the official Dutch government source). The information I need is house type, house size, year of construction, address, property valuation, and annual gross salary in Example JSON format.

        Example JSON format:
        {
            "woz_value": 267.000,
            "property_type": "apartment",
            "property_size": 100,
            "construction_year": 2010,
            "address": "123 Main St, Anytown, USA",
            "valuation_date": "2023-01-01",
            "gross_annual_salary": 50000
        }
        PROMPT;

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o',
            'response_format' => ['type' => 'json_object'],
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $prompt,
                ]
            ],
            'max_tokens' => 500,
        ]);
        return $response->choices[0]->message->content;
    }
}
