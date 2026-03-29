<?php

namespace App\Services;

use App\Enums\NewsletterStatus;
use App\Events\NewsletterDispatched;
use App\Models\Newsletter;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Service gérant la logique métier des newsletters.
 * Centralise la création, la segmentation (calcul de l'audience) et le déclenchement des envois.
 */
class NewsletterService
{
    /**
     * Crée une nouvelle newsletter et déclenche son processus d'expédition ou de programmation.
     *
     * @param array $data Données validées du formulaire (subject, body, tag_ids, scheduled_at, is_public)
     * @param User $user L'administrateur créateur
     * @return Newsletter
     * @throws \RuntimeException Si aucun abonné actif ne correspond aux critères de segmentation
     */
    public function createAndDispatch(array $data, User $user): Newsletter
    {
        return DB::transaction(function () use ($data, $user) {
            // Création de l'enregistrement de la campagne
            $newsletter = Newsletter::create([
                'subject'      => $data['subject'],
                'body'         => $data['body'],
                'is_public'    => $data['is_public'] ?? false,
                'scheduled_at' => $data['scheduled_at'] ?? null,
                'status'       => NewsletterStatus::DRAFT,
                'created_by'   => $user->id,
            ]);

            // Association des segments de ciblage
            if (!empty($data['tag_ids'])) {
                $newsletter->tags()->sync($data['tag_ids']);
            }

            // Calcul de l'audience cible (abonnés qualifiés pour l'envoi)
            $query = Subscriber::active();

            if (!empty($data['tag_ids'])) {
                $query->whereHas('tags', function ($q) use ($data) {
                    $q->whereIn('tags.id', $data['tag_ids']);
                });
            }

            $totalRecipients = $query->count();

            // Interruption du processus si l'audience est nulle
            if ($totalRecipients === 0) {
                throw new \RuntimeException("Aucun abonné actif ne correspond aux segments sélectionnés.");
            }

            // Mise à jour finale du statut selon la programmation
            $status = $newsletter->scheduled_at 
                ? NewsletterStatus::SCHEDULED 
                : NewsletterStatus::SENDING;

            $newsletter->update([
                'total_recipients' => $totalRecipients,
                'status'           => $status,
            ]);

            // Déclenche l'événement intercepté par DispatchNewsletterJob
            event(new NewsletterDispatched($newsletter));

            return $newsletter;
        });
    }
}
