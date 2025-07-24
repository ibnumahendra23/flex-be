<?php

namespace App\Http\Resources\Dashboard;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class PipelineCardResource extends BaseResource
{
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'color' => $this->color,
            'title' => $this->title,
            'description' => $this->description,
            'send_email_automatic' => $this->send_email_automatic,
            'mail_template' => $this->mail_template,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
