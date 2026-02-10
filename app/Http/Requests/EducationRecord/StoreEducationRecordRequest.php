<?php

namespace App\Http\Requests\EducationRecord;

use Illuminate\Foundation\Http\FormRequest;

class StoreEducationRecordRequest extends FormRequest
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
            'education_level_id' => 'required|integer|exists:education_levels,id',
            'education_group_id' => 'required|integer|exists:education_groups,id',
            'education_major_id' => 'required|integer|exists:education_majors,id',
            'university_type_id' => 'required|integer|exists:university_types,id',
            'file' => 'required|file|mimes:jpeg,png,jpg,pdf'
        ];
    }
}

