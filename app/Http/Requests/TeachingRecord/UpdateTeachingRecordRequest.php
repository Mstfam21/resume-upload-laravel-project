<?php

namespace App\Http\Requests\TeachingRecord;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeachingRecordRequest extends FormRequest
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
            'resume_id' => 'integer|exists:resumes,id',
            'course_name' => 'string|max:255',
            'started_at' => 'date',
            'ended_at' => 'date',
            'duration' => 'integer',
            'teaching_level_id' => 'integer|exists:teaching_levels,id',
            'presenter_type_id' => 'integer|exists:presenter_types,id',
            'presenter_name' => 'string|max:255',
            'teaching_city_id' => 'integer|exists:cities,id',
            'file' => 'file|mimes:jpeg,png,jpg,pdf'
        ];
    }
}
