<?php

namespace App\Http\Resources;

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
        $resource = parent::toArray($request);
        $resource['total'] = $this->whenHas('total');
        $resource['items'] = OrderItemResource::collection($this->whenLoaded('items'));
        return $resource;
    }
}
