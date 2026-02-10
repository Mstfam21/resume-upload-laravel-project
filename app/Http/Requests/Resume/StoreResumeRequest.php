<?php

namespace App\Http\Requests\Resume;

use Illuminate\Foundation\Http\FormRequest;

class StoreResumeRequest extends FormRequest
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
            'first_name' => "required|string|max:255",
            'last_name' => "required|string|max:255",
            'father_name' => "required|string|max:255",
            'gender_id' => "required|integer|exists:genders,id",
            'username' => "required|digits:10",
            'phone' => "required|digits:11",
            'resident_city_id' => "required|integer|exists:cities,id",
            'birth_city_id' => "required|integer|exists:cities,id",
            'birth_date' => "required|date",
            'address' => "required|string",
            'zipcode' => "required|digits:10"
        ];
    }
}
