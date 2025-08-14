<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Ensure only logged-in users can submit checkout
        return auth()->check();
    }

public function rules(): array
{
    return [
        'email'       => ['required', 'email'],
        'phone'       => ['required', 'string', 'max:30'],
        'first_name'  => ['required', 'string', 'max:60'],
        'last_name'   => ['required', 'string', 'max:60'],
        'address'     => ['required', 'string', 'max:200'],
        'city'        => ['required', 'string', 'max:60'],
        'state'       => ['nullable', 'string', 'max:60'],
        'postal_code' => ['required', 'string', 'max:20'],
        'country'     => ['required', 'string', 'max:60'],
    ];
}
}
