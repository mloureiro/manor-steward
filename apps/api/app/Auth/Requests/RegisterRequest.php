<?php

namespace App\Auth\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Public endpoint
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email|max:255|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',      // At least 1 lowercase
                'regex:/[A-Z]/',      // At least 1 uppercase
                'regex:/[0-9]/',      // At least 1 number
                'regex:/[@$!%*?&#]/', // At least 1 special char
            ],
            'type' => 'required|string|in:account_holder,brand_admin',
        ];
    }

    public function messages(): array
    {
        return [
            'password.regex' => 'The password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
            'type.in' => 'The selected type is invalid. Only account_holder and brand_admin can self-register.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Normalize email: trim and lowercase
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim($this->input('email'))),
            ]);
        }
    }
}
