<?php

namespace App\Http\Requests\KitItem;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKitItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $itemId = $this->route('kit_item')?->id ?? $this->route('kit_item');

        return [
            'name' => [
                'sometimes', 
                'required', 
                'string', 
                'max:255', 
                'unique:kit_items,name,' . $itemId
            ],
            'comment' => [
                'nullable', 
                'string', 
                'max:1000'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название детали не может быть пустым.',
            'name.unique'   => 'Деталь с таким названием уже существует в системе.',
            'name.max'      => 'Название детали слишком длинное.',
            'comment.max'   => 'Комментарий слишком длинный.',
        ];
    }
}