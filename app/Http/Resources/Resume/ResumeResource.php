<?php

namespace App\Http\Resources\Resume;

use App\Http\Resources\City\CityResource;
use App\Http\Resources\Gender\GenderResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResumeResource extends JsonResource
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
        "id"=> $this->id,
        "first_name"=> $this->first_name,
        "last_name"=> $this->last_name,
        "father_name"=> $this->father_name,
        "gender"=> new GenderResource($this->gender),
        "username"=> $this->username,
        "phone"=> $this->phone,
        "residentCity"=> new CityResource($this->residentCity),
        "birthCity"=> new CityResource($this->birthCity),
        "birth_date"=> $this->birth_date,
        "address"=> $this->address,
        "zipcode"=> $this->zipcode,
        "created_at"=> $this->created_at,
        "updated_at"=>$this->updated_at
        ];
    }
}
