<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class VenderRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'business_name' => 'required|string|max:100',
            'business_type' => 'required|in:Retailer,Manufacturer,Artisan,Other,Importer,Wholesaler',
            'phone' => 'required|string|max:10|unique:vendors,phone',
            'address' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ];
    }
}
