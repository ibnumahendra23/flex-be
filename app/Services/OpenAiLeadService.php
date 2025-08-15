<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class OpenAiLeadService
{
    public function getAnalyzeOfLead($postal_code, $house_number)
    {
        $prompt = <<<PROMPT
        Zoek naar WOZ Waarde-informatie, postcode {{$postal_code}} en huisnummer {{$house_number}}. De informatie die ik nodig heb is het type huis, huisoppervlakte, bouwjaar, adres, WOZ-waarde en bruto jaarsalaris. Presenteer dit in json-formaat.
        PROMPT;

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'Je bent een AI die tekst van bonnetjes uitleest en gestructureerde data retourneert.'
                ],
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