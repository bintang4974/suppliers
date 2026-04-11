<?php

namespace App\Http\Requests\Layup;

use App\Models\CltLayup;
use Illuminate\Foundation\Http\FormRequest;

class StoreLayupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', CltLayup::class);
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
