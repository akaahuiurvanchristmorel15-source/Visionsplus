<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportGameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'game_data'                      => ['required', 'array'],
            'game_data.num_mines'            => ['required', 'integer', 'between:1,10'],
            'game_data.bet_amount'           => ['nullable', 'numeric', 'min:0'],
            'game_data.status'               => ['nullable', 'string', 'in:won,lost,active'],
            'game_data.multiplier'           => ['nullable', 'numeric', 'min:1'],
            'game_data.grid_config'          => ['nullable', 'array'],
            'game_data.cells'                => ['required', 'array', 'size:25'],
            'game_data.cells.*.row'          => ['required', 'integer', 'between:1,5'],
            'game_data.cells.*.col'          => ['required', 'integer', 'between:1,5'],
            'game_data.cells.*.type'         => ['required', 'string', 'in:star,mine'],
            'game_data.cells.*.revealed'     => ['nullable', 'boolean'],
        ];
    }

    /**
     * Helper pour extraire directement le sous-ensemble de données validées du jeu.
     */
    public function getImportData(): array
    {
        return $this->validated()['game_data'];
    }
}