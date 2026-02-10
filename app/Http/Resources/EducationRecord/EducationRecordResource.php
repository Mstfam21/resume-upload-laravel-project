<?php

namespace App\Http\Resources\EducationRecord;

use App\Http\Resources\EducationGroup\EducationGroupResource;
use App\Http\Resources\EducationLevel\EducationLevelResource;
use App\Http\Resources\EducationMajor\EducationMajorResource;
use App\Http\Resources\Resume\ResumeResource;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EducationRecordResource extends JsonResource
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
            "educationGroup" => new EducationGroupResource($this->educationGroup),
            "educationLevel" => new EducationLevelResource($this->educationLevel),
            "educationMajor" => new EducationMajorResource($this->educationMajor),
            "universityType" => new EducationMajorResource($this->universityType),
            "created_at"=> $this->created_at,
            "updated_at"=>$this->updated_at
        ];
    }
}
