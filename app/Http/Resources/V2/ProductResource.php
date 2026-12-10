<?php

namespace App\Http\Resources\V2;
use App\Http\Resources\V1\ProductResource as V1ProducrResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends V1ProducrResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request) , [
            'price_formatted'=>number_format($this->price)
        ]);
    }
}
