<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'fields' => ['nullable', 'array'],
            'fields.*.id' => ['required', 'string', 'max:100'],
            'fields.*.value' => ['nullable', 'string', 'max:5000'],
            'items' => ['nullable', 'array'],
            'items.*.id' => ['required', 'string', 'max:100'],
            'items.*.title' => ['nullable', 'string', 'max:255'],
            'items.*.subtitle' => ['nullable', 'string', 'max:255'],
            'items.*.meta' => ['nullable', 'string', 'max:500'],
            'items.*.description' => ['nullable', 'string', 'max:2500'],
            'items.*.points' => ['nullable', 'string', 'max:2500'],
            'items.*.image' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
