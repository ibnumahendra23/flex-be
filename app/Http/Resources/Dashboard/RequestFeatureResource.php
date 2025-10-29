<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use App\Enums\ProjectStatusEnum;
use App\Http\Resources\BaseResource;
use Illuminate\Support\Facades\Auth;

class RequestFeatureResource extends BaseResource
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
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'created_by' => $this->createdBy->name,
            'likes' => $this->likes,
            'dislikes' => $this->dislikes,
            'is_like' => $this->reactions()->where('user_id', Auth::user()->id)->where('reaction', 'like')->exists(),
            'is_dislike' => $this->reactions()->where('user_id', Auth::user()->id)->where('reaction', 'dislike')->exists(),
            'comments' => $this->comments,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
