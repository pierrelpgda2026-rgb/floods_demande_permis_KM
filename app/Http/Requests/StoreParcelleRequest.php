<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreParcelleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['citoyen', 'administrateur']);
    }

    public function rules(): array
    {
        $rules = [
            'geom' => ['required', 'array'], // coordonnées du polygone
            'type_construction' => ['required', 'string', 'max:255'],
            'description_projet' => ['nullable', 'string', 'max:1000'],
            'reference_cadastrale' => ['nullable', 'string', 'max:255'],
        ];

        if ($this->user()?->role === 'administrateur') {
            $rules['demandeur_id'] = [
                'required',
                Rule::exists('users', 'id')->where('role', 'citoyen'),
            ];
        }

        return $rules;
    }
}