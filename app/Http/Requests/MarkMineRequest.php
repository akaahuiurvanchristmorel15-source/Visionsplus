<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MarkMineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'row'                   => ['required', 'integer', 'between:1,5'],
            'col'                   => ['required', 'integer', 'between:1,5'],
            'num_mines'             => ['nullable', 'integer', 'between:1,10'],
            'existing_mines'        => ['nullable', 'array'],
            'existing_mines.*.row'  => ['required_with:existing_mines', 'integer', 'between:1,5'],
            'existing_mines.*.col'  => ['required_with:existing_mines', 'integer', 'between:1,5'],
            'existing_mines.*.type' => ['required_with:existing_mines', 'string', 'in:mine'],
        ];
    }
}