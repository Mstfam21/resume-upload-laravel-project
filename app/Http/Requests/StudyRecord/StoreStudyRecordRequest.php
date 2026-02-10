<?php

namespace App\Http\Requests\StudyRecord;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudyRecordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'resume_id' => 'required|integer|exists:resumes,id',
            'course_name' => 'required|string|max:255',
            'started_at' => 'required|date',
            'ended_at' => 'required|date',
            'duration' => 'required|integer',
            'presenter_type_id' => 'required|integer|exists:presenter_types,id',
            'presenter_name' => 'required|string|max:255',
            'study_city_id' => 'required|integer|exists:cities,id',
            'file' => 'required|file|mimes:jpeg,png,jpg,pdf'
        ];
    }
}
