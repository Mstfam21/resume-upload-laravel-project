<?php

namespace App\Http\Resources\CompileTranslationRecord;

use App\Http\Resources\LectureType\LectureTypeResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Resume\ResumeResource;

class CompileTranslationRecordResource extends JsonResource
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
            "lecture_name" => $this->lecture_name,
            "lectureType" => new LectureTypeResource($this->lectureType),
            "publish_year"=> $this->publish_year,
            "publisher"=> $this->publisher,
            "created_at"=> $this->created_at,
            "updated_at"=>$this->updated_at
        ];
    }
}
