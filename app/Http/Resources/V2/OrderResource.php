<?php

namespace App\Http\Resources\V2;

use App\Http\Resources\V1\OrderResource as V1OrdersResource;
use Illuminate\Http\Request;

class OrderResource extends V1OrdersResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'total_formatted' => number_format($this->total_amount),
        ]);
    }
}
