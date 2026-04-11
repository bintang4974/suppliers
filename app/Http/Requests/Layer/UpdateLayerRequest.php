<?php

namespace App\Http\Requests\Layer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('layer'));
    }

    public function rules(): array
    {
        $layer = $this->route('layer');
        $layupId = $layer?->layup_id;

        return [
            'layer_order' => [
                'nullable',
                'integer',
                'min:1',
                Rule::unique('clt_layers')
                    ->where(fn($q) => $q->where('layup_id', $layupId))
                    ->whereNull('deleted_at')
                    ->ignore($layer?->id),
            ],
            'thickness' => ['required', 'numeric', 'min:0.01', 'max:9999'],
            'width' => ['required', 'numeric', 'min:0.01', 'max:9999'],
            'angle' => ['required', 'numeric', 'min:0', 'max:360'],
            'grade' => ['nullable', 'string', 'max:100'],
        ];
    }
}
