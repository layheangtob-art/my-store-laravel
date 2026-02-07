<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => strtoupper($request->name), //Str::uppercase() 
            'bio' =>  $request->bio, 
            'nationality' => strtolower($request->nationality) ,
            // 'created_at' => $request->created_at,
            // 'updated_at' => $request->updated_at,
        ];
    }
}
