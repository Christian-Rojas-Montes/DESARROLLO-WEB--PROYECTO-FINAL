<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFieldRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:120',
            'sport_type' => 'required|in:futbol,voley,tenis',
            'price_per_hour' => 'required|numeric|min:0',
            'status' => 'required|in:disponible,mantenimiento',
            'capacity' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'image' => 'nullable|image|max:4096',
        ];
    }
}
