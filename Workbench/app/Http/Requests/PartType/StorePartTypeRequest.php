<?php

namespace App\Http\Requests\PartType;

use Illuminate\Foundation\Http\FormRequest;

class StorePartTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'comment' => ['nullable', 'string'],
        ];
    }
}