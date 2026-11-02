<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderFormRequest extends FormRequest
{
    
    public function authorize(): bool
    {
        return auth()->check();
    }

  
    public function rules(): array
    {
        return [
        'customer_name'    => 'required|string|max:255',
        'customer_email'   => ['required', 'email', 'max:255'],
        'customer_phone'   => 'required|string|max:20',
        'customer_address' => ['required', 'string', 'max:500'],
        'customer_city'    => 'required|string',
        'customer_country' => 'required|string',
        'payment_method' => ['required', 'in:cash,stripe'], 
        ];
    }
}
