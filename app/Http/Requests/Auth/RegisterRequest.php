<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role_slug' => ['required', 'string', 'in:manager,member'],
            'mess_name' => ['required_if:role_slug,manager', 'nullable', 'string', 'max:255'],
            'mess_id' => ['required_if:role_slug,member', 'nullable', 'exists:messes,id'],
        ];
    }
}
