<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class OpenAiInvoiceService
{
    public function createInvoiceFromAi($base64Image, $mimeType)
    {
        // $prompt = <<<PROMPT
        // Zoek naar WOZ Waarde-informatie, postcode {{$postal_code}} en huisnummer {{$house_number}}. De informatie die ik nodig heb is het type huis, huisoppervlakte, bouwjaar, adres, WOZ-waarde en bruto jaarsalaris. Presenteer dit in json-formaat.
        // PROMPT;

            $response = OpenAI::chat()->create([
                'model' => 'gpt-4o',
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => 'Extract the invoice data as a JSON object. I need the following information: like example json format, for discount_type I need percentage or fixed and an array of items. Each item should have title, quantity, unit_price, and total. The total_amount should be the grand total of the invoice.

                                Example JSON format:
                                {
                                    "total_amount": 1500000.00,
                                    "payment_date": "2023-12-31",
                                    "status": "concept",
                                    "vat_amount": 10,
                                    "subtotal": 1363636.36,
                                    "discount_amount": 0,
                                    "discount_type": "percentage",
                                    "total_amount": 1500000.00,
                                    "total_inc_vat": 1500000.00,
                                    "items": [
                                        {
                                            "title": "Laptop",
                                            "description": "A high-end gaming laptop",
                                            "unit": "pcs",
                                            "quantity": 1,
                                            "vat_amount": 21,
                                            "unit_price": 1000000.00,
                                            "total": 1000000.00
                                        },
                                        {
                                            "title": "Monitor",
                                            "description": "4K UHD Monitor",
                                            "unit": "pcs",
                                            "quantity": 1,
                                            "vat_amount": 21,
                                            "unit_price": 500000.00,
                                            "total": 500000.00
                                        }
                                    ]
                                }',
                            ],
                            [
                                'type' => 'image_url',
                                'image_url' => [
                                    'url' => 'data:' . $mimeType . ';base64,' . $base64Image,
                                ],
                            ],
                        ],
                    ],
                ],
            ]);
        return $response->choices[0]->message->content;
    }
}