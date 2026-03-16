<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreatePollRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // autorização pública
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|min:10|max:100',
            'description' => 'required|string|min:10|max:300',
            'date_start' => 'required|date_format:Y-m-d H:i:s|after:date',
            'date_end' => 'required|date_format:Y-m-d H:i:s|after:date_start',
            'is_active' => 'boolean',
        ];
    }
}
