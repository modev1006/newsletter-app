<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Requête de validation pour le processus d'inscription au Landing Page.
 * Valide l'absence de doublons avec exclusion des inactifs, contrôle DNS/RFC des adresses.
 */
class StoreSubscriberRequest extends FormRequest
{
    /**
     * Point d'accès public, autorisation accordée par défaut.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Spécifie les règles métier à appliquer à l'entrée.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'max:255',
                'email:rfc,dns', // Exige conformité aux standards et vérifie l'hôte enregistrement MX.
                Rule::unique('subscribers', 'email')->where(fn($query) => $query->where('is_active', true)),
            ],
            'name' => [
                'nullable',
                'string',
                'max:100',
                'regex:/^[\pL\s\-]+$/u',
            ],
        ];
    }

    /**
     * Dictionnaire personnalisé des messages d'erreurs d'entrée.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Veuillez saisir votre adresse email.',
            'email.email'    => 'L\'adresse email n\'est pas valide ou le domaine n\'existe pas.',
            'email.unique'   => 'Cette adresse email est déjà active dans notre base d\'abonnés.',
            'email.max'      => 'L\'adresse email ne peut pas dépasser 255 caractères.',
            'name.max'       => 'Le nom ne peut pas dépasser 100 caractères.',
            'name.regex'     => 'Le nom ne peut contenir que des lettres, des espaces et des tirets.',
        ];
    }
}
