<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'branch_id' => ['required', 'exists:branches,id'],
            'name' => ['required', 'string', 'max:255'],
            'difficulty_level' => ['required', 'string', 'max:255'],
            'parts' => ['nullable', 'array'],
            'parts.*.id' => ['required', 'exists:part_types,id'],
            'parts.*.count' => ['required', 'integer', 'min:1'],
            'parts.*.is_available' => ['required', 'boolean'],
        ];
    }
}