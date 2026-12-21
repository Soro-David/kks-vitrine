<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:60'],
            'project_types' => ['required', 'array', 'min:1'],
            'project_types.*' => ['required', 'string', 'max:120'],
            'timeline' => ['nullable', 'string', 'max:120'],
            'budget_range' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'min:5', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Veuillez renseigner votre nom et prénom.',
            'email.required' => 'Veuillez renseigner votre adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'project_types.required' => 'Veuillez sélectionner au moins un type de projet.',
            'project_types.min' => 'Veuillez sélectionner au moins un type de projet.',
            'message.required' => 'Veuillez décrire brièvement votre projet.',
            'message.min' => 'Votre message doit contenir au moins 5 caractères.',
        ];
    }
}

