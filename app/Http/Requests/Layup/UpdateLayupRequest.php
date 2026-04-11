<?php

namespace App\Http\Requests\Layup;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLayupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('layup'));
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'species_grade' => ['nullable', 'string', 'max:255'],
            'revision' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,draft,archived'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
