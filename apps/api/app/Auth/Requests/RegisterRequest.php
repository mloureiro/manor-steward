<?php

namespace App\Auth\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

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
            'password' => ['required', Password::defaults()],
            'type' => 'required|string|in:account_holder,brand_admin',
        ];
    }

    public function messages(): array
    {
        return [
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
