<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'message' => $this->message,
            'type' => $this->type,
            'data' => $this->data,
            'is_read' => (bool) $this->is_read,
            'read_at' => $this->read_at,
            'action_url' => $this->action_url,
            'expires_at' => $this->expires_at,
            'created_at' => $this->created_at,
        ];
    }
}
