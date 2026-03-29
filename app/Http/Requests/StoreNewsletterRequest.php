<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Requête de formulaire pour la création et l'envoi d'une newsletter.
 */
class StoreNewsletterRequest extends FormRequest
{
    /**
     * Seuls les administrateurs authentifiés peuvent envoyer des newsletters.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Règles de validation.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'subject' => ['required', 'string', 'min:3', 'max:255'],
            'body' => ['required', 'string', 'min:10'],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => ['exists:tags,id'],
            'scheduled_at' => ['nullable', 'date', 'after:now'],
            'is_public' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Messages d'erreur personnalisés.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'subject.required' => 'Le sujet est obligatoire.',
            'subject.min' => 'Le sujet doit contenir au moins 3 caractères.',
            'subject.max' => 'Le sujet ne peut pas dépasser 255 caractères.',
            'body.required' => 'Le contenu de la newsletter est obligatoire.',
            'body.min' => 'Le contenu doit contenir au moins 10 caractères.',
        ];
    }
}
