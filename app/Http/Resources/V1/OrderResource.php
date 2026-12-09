<?php

namespace App\Http\Resources\V1;

use App\Http\Resources\V1\OrderItemsResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'status'=>$this->status,
            'total'=>$this->total,
            'created_at'=>$this->created_at->toDateTimeString(),
            'items'=>OrderItemsResource::collection($this->whenLoaded('items'))
        ];
    }
}
