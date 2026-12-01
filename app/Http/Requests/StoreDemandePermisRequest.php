<?php

namespace App\Http\Requests;

use App\Enums\PieceDossier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDemandePermisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // on affinera avec des policies plus tard
    }

    public function rules(): array
    {
        $rules = [
            'parcelle_id' => ['required', 'exists:parcelles,id'],
            'type_construction' => ['required', 'string', 'max:255'],
            'description_projet' => ['nullable', 'string'],
            'titre_foncier_definitif' => ['sometimes', 'boolean'],
        ];

        if ($this->user()?->role === 'administrateur') {
            $rules['demandeur_id'] = [
                'required',
                Rule::exists('users', 'id')->where('role', 'citoyen'),
            ];
        }

        foreach (PieceDossier::cases() as $piece) {
            $rules[$piece->value] = ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'];
        }

        return $rules;
    }
}