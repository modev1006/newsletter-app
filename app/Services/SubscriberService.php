<?php

namespace App\Services;

use App\Events\SubscriberRegistered;
use App\Models\Subscriber;
use Illuminate\Support\Str;

/**
 * Service gérant la logique métier des abonnés.
 * Centralise les processus d'inscription, de vérification double opt-in et de désabonnement.
 */
class SubscriberService
{
    /**
     * Inscrit un nouvel abonné avec un statut inactif en attente de validation (Double Opt-in).
     *
     * @param array $data Les données validées (email, name)
     * @return Subscriber
     */
    public function register(array $data): Subscriber
    {
        // Supprime l'abonné s'il existe déjà mais qu'il n'a jamais validé son inscription
        Subscriber::where('email', $data['email'])
            ->where('is_active', false)
            ->delete();

        // Crée l'abonné avec un jeton d'activation unique
        $subscriber = Subscriber::create(array_merge($data, [
            'is_active' => false,
            'token'     => Str::random(64),
        ]));

        // Déclenche l'événement pour l'envoi de l'email de confirmation
        event(new SubscriberRegistered($subscriber));

        return $subscriber;
    }

    /**
     * Vérifie et active un compte abonné via son jeton unique.
     *
     * @param string $token Le jeton de validation reçu par email
     * @return Subscriber
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Si le jeton est invalide
     */
    public function verify(string $token): Subscriber
    {
        $subscriber = Subscriber::where('token', $token)->firstOrFail();

        $subscriber->update([
            'is_active'    => true,
            'confirmed_at' => now(),
        ]);

        return $subscriber;
    }

    /**
     * Permet à un abonné de se retirer définitivement de la liste de diffusion.
     *
     * @param string $token Le jeton lié au compte de l'abonné
     * @return Subscriber L'utilisateur supprimé
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Si le jeton est invalide
     */
    public function unsubscribe(string $token): Subscriber
    {
        $subscriber = Subscriber::where('token', $token)->firstOrFail();

        $subscriber->delete();

        return $subscriber;
    }
}
