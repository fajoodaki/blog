<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TokenResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'auth' => [
                'access_token' => $this->resource,
                'token_type' => "bearer",
                'expires_in' => auth('api')->factory()->getTTL() * 60,
            ],
        ];
    }
}
