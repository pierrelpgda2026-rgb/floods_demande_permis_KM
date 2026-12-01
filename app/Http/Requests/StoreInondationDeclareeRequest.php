<?php

namespace App\Http\Requests;

use App\Enums\TypeInondation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInondationDeclareeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type_inondation' => ['required', Rule::enum(TypeInondation::class)],
            'type_autre' => ['required_if:type_inondation,autre', 'nullable', 'string', 'max:100'],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'telephone' => ['required', 'string', 'regex:/^(\+221)?\s?7[0-9]{8}$/'],
            'canal' => ['nullable', Rule::in(['telephone', 'whatsapp', 'guichet'])],
        ];
    }

    public function messages(): array
    {
        return [
            'latitude.required' => 'La latitude est obligatoire',
            'longitude.required' => 'La longitude est obligatoire',
            'photo.required' => 'Une photo de la zone inondée est obligatoire.',
            'photo.image' => 'Le fichier doit être une image (jpg, png ou webp).',
            'photo.mimes' => 'Le fichier doit être une image (jpg, png ou webp).',
            'photo.max' => 'La photo ne doit pas dépasser 4 Mo.',
            'type_inondation.required' => 'Veuillez choisir un type d\'inondation.',
            'type_autre.required_if' => 'Veuillez préciser le type d\'inondation.',
            'nom.required' => 'Le nom est obligatoire',
            'prenom.required' => 'Le prénom est obligatoire',
            'telephone.required' => 'Le téléphone est obligatoire',
            'telephone.regex' => 'Le téléphone doit être un numéro sénégalais valide.',
        ];
    }
}