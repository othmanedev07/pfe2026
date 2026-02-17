<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "nom" => "required|string|min:3",
            'prenom' => "required|string|min:3",
            "email" => "required|email|unique:users",
            "password" => "required|min:4|confirmed",
            "telephone" => "required|min:10|max:10"
        ];
    }

    public function messages(): array
    {
        return [
            //nom
            "nom.required" => "Le nom est obligatoire.",
            "nom.string" => "Le nom doit être une chaîne de caractères.",
            "nom.min" => "Le nom doit contenir au moins 3 caractères.",

            // Prénom
            "prenom.required" => "Le prénom est obligatoire.",
            "prenom.string" => "Le prénom doit être une chaîne de caractères.",
            "prenom.min" => "Le prénom doit contenir au moins 3 caractères.",

            // Email
            "email.required" => "L'email est obligatoire.",
            "email.email" => "L'email doit être une adresse valide.",
            "email.unique" => "Cet email est déjà utilisé.",

            // Password
            "password.required" => "Le mot de passe est obligatoire.",
            "password.min" => "Le mot de passe doit contenir au moins 4 caractères.",
            "password.confirmed" => "La confirmation du mot de passe ne correspond pas.",

            // Téléphone
            "telephone.required" => "Le numéro de téléphone est obligatoire.",
            'telephone.min' => 'Le numéro de téléphone doit contenir exactement 10 chiffres.',
            'telephone.max' => 'Le numéro de téléphone doit contenir exactement 10 chiffres.',
        ];
    }
}
