<?php

namespace App\Http\Requests\PartType;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePartTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'comment' => ['nullable', 'string'],
        ];
    }
}