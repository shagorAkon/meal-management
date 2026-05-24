<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MessUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only managers are allowed to update the mess settings
        return $this->user()->hasRole('manager');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ];
    }
}
