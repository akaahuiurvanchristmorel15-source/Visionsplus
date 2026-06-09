<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StartPredictionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'num_mines'     => ['nullable', 'integer', 'between:1,10'],
            'force_refresh' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'force_refresh' => $this->boolean('force_refresh'),
        ]);
    }
}