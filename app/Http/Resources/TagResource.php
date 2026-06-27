<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TagResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // 💡 仕様書に指定されたフィールドのみを出力します
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }
}
