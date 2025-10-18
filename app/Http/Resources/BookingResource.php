<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id"=> $this->id,
       'user'=> $this->user,
            'event'=> $this->event,
            'status'=> $this->status,
            
         
           
            'created_at'=> $this->created_at->diffForHumans(),
            'updated_at'=> $this->updated_at->diffForHumans(),
         
           
            'isActive'=> $this->isActive,
            
            
        ];
    }
}
