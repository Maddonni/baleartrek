<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuardarUserRequest extends FormRequest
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
    public function rules()
    {
        if ($this->isMethod('post')) {
            // CREATE
            return [
                'password1' => ['required', 'string', 'min:6'],
                'password2' => ['required', 'same:password1'],
            ];
        }

        // UPDATE
        return [
            'password1' => ['nullable', 'string', 'min:6'],
            'password2' => ['nullable', 'same:password1'],
        ];
    }

}
