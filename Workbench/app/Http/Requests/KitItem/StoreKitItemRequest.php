<?php

namespace App\Http\Requests\KitItem;

use Illuminate\Foundation\Http\FormRequest;

class StoreKitItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    /**
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required', 
                'string', 
                'max:255', 
                'unique:kit_items,name'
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
            'name.required' => 'Название детали обязательно для заполнения.',
            'name.unique'   => 'Деталь с таким названием уже существует.',
            'name.max'      => 'Название детали не должно превышать 255 символов.',
            'comment.max'   => 'Комментарий не должен превышать 1000 символов.',
        ];
    }
}