<?php

namespace App\Http\Requests\Resume;

use Illuminate\Foundation\Http\FormRequest;

class UpdateResumeRequest extends FormRequest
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
            'first_name' => "string|max:255",
            'last_name' => "string|max:255",
            'father_name' => "string|max:255",
            'gender_id' => "integer|exists:genders,id",
            'username' => "digits:10",
            'phone' => "digits:11",
            'resident_city_id' => "integer|exists:cities,id",
            'birth_city_id' => "integer|exists:cities,id",
            'birth_date' => "date",
            'address' => "string",
            'zipcode' => "digits:10"
        ];
    }
}
