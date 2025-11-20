<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class OpenAiCostService
{
    public function createCostFromAi($base64Image, $mimeType)
    {
        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o',
            'response_format' => ['type' => 'json_object'],
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'text',
                            'text' => 'You are a data extraction system.  
Your task is to read invoice/expense text and return the requested information in JSON format.  
Make sure to return only valid JSON without any additional text.  

Fields to extract:
- company (string)
- due_date or date (YYYY-MM-DD or today if not available with format YYYY-MM-DD)
- description (string)
- type (string)
- amount (number)
- percentage (number/0 if not available)
- vat_amount (number/0 if not available)
- total_amount (number)
- notes (string/empty string if not available)
- tags (array of strings, empty if not available)

### Example Input:
Invoice:
Company: My Company  
Project ID: xxx  
Due date: 2025-07-04  
Description: description  
Amount: 12000  
Percentage: 10  
VAT Amount: 9000  
Total Amount: 15000  
Notes: this is a note  
Tags: variable, motor  

### Example Output:
{
  "company": "My Company",
  "due_date": "2025-07-04",
  "description": "description",
  "amount": 12000,
  "percentage": 10,
  "vat_amount": 9000,
  "total_amount": 15000,
  "notes": "this is a note",
  "tags": ["variable", "motor"]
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
