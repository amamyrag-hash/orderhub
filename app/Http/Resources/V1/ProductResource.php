<?php

namespace App\Http\Resources\V1;

use App\Http\Resources\V1\CategoryResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
           "name"=> $this->name,
           "price"=> $this->price,
           "description"=>$this->description,
           "stock"=>$this->stock,
           "barcode"=>$this->barcod,
           "category"=>new CategoryResource($this->whenLoaded('category'))
        ];
    }
}
