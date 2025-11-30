<?php

namespace App\Http\Requests\Location;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreUserLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // el Gateway ya validó al usuario
    }

    public function rules(): array
    {
        return [
            'latitude' => ['required','numeric','between:-90,90'],
            'longitude' => ['required','numeric','between:-180,180'],
            'accuracy' => ['nullable','numeric','min:0'],
            'source' => ['nullable','string','max:50'],
            'recorded_at' => ['nullable','date'],
        ];
    }
}
