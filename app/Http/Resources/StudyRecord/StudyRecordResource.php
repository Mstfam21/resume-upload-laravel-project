<?php

namespace App\Http\Resources\StudyRecord;

use App\Http\Resources\City\CityResource;
use App\Http\Resources\PresenterType\PresenterTypeResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Resume\ResumeResource;

class StudyRecordResource extends JsonResource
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
            "presenter"=> new PresenterTypeResource($this->presenterType),
            "presenter_name"=> $this->presenter_name,
            "studyCity"=> new CityResource($this->studyCity),
            "created_at"=>$this->created_at,
            "updated_at"=>$this->updated_at
        ];
    }
}
