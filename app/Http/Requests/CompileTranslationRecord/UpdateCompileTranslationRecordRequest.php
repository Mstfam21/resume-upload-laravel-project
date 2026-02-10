<?php

namespace App\Http\Requests\CompileTranslationRecord;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompileTranslationRecordRequest extends FormRequest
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
            'lecture_name' => 'string|max:255',
            'lecture_type_id' => 'integer|exists:lecture_types,id',
            'publish_year' => 'integer',
            'publisher' => 'string|max:255',
            'file' => 'file|mimes:jpeg,png,jpg,pdf',
        ];
    }
}
