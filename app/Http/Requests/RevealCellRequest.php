<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RevealCellRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'row' => ['required', 'integer', 'between:1,5'],
            'col' => ['required', 'integer', 'between:1,5'],
        ];
    }

    public function messages(): array
    {
        return [
            'row.between' => 'La ligne doit être comprise entre 1 et 5.',
            'col.between' => 'La colonne doit être comprise entre 1 et 5.',
        ];
    }
}