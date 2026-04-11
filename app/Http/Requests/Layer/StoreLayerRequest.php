<?php

namespace App\Http\Requests\Layer;

use App\Models\CltLayer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', CltLayer::class);
    }

    public function rules(): array
    {
        $layupId = $this->route('layup')?->id;

        return [
            'layer_order' => [
                'nullable',
                'integer',
                'min:1',
                Rule::unique('clt_layers')->where(fn($q) => $q->where('layup_id', $layupId))->whereNull('deleted_at'),
            ],
            'thickness' => ['required', 'numeric', 'min:0.01', 'max:9999'],
            'width' => ['required', 'numeric', 'min:0.01', 'max:9999'],
            'angle' => ['required', 'numeric', 'min:0', 'max:360'],
            'grade' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'layer_order.unique' => 'A layer with this order number already exists in this layup.',
            'thickness.required' => 'Thickness is required.',
            'width.required' => 'Width is required.',
            'angle.required' => 'Angle is required.',
        ];
    }
}
