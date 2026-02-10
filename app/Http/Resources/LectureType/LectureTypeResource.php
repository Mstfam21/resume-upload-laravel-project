<?php

namespace App\Http\Resources\LectureType;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LectureTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return
        [
            "id" => $this->id,
            "name" => $this->name
        ];
    }
}
