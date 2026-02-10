<?php

namespace App\Http\Resources\TeachingRecord;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Resume\ResumeResource;
use App\Http\Resources\City\CityResource;
use App\Http\Resources\PresenterType\PresenterTypeResource;
use App\Http\Resources\TeachingLevel\TeachingLevelResource;

class TeachingRecordResource extends JsonResource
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
            "resume_id" => $this->resume_id,
            "resume" => new ResumeResource($this->whenLoaded('resume')),
            "course_name"=> $this->course_name,
            "started_at"=> $this->started_at,
            "ended_at"=> $this->ended_at,
            "duration"=> $this->duration,
            "teachingLevel"=> new TeachingLevelResource($this->teachingLevel),
            "presenterType"=> new PresenterTypeResource($this->presenterType),
            "presenter_name"=> $this->presenter_name,
            "teachingCity"=> new CityResource($this->teachingCity),
            "created_at"=>$this->created_at,
            "updated_at"=>$this->updated_at
        ];
    }
}
