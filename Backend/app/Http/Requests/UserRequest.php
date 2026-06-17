<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
        $userId = $this->route('user') ? $this->route('user')->id : null;

        return [
            'name' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'dni' => 'required|string|unique:users,dni,' . $userId,
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users,email,' . $userId,
            'password' => 'nullable|string|min:6',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => "Cal informar un nom, max 255 caràcters",
            'lastname.required' => "Cal informar un cognom, max 255 caràcters",
            'dni.required' => "Cal informar un dni",
            'dni.unique' => "Aquest DNI ja està registrat",
            'phone.max' => "Maxim 255 caràcters",
        ];
    }

}
