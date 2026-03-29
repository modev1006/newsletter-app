<?php

namespace App\Listeners;

use App\Events\NewsletterDispatched;
use App\Jobs\SendNewsletterJob;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Écouteur qui se charge de mettre le Job d'envoi en file d'attente.
 */
class DispatchNewsletterJob
{
    /**
     * Traite l'événement.
     */
    public function handle(NewsletterDispatched $event): void
    {
        $newsletter = $event->newsletter;

        // Si la newsletter est déjà programmée ou envoyée, on ne fait rien
        // (Sauf si on veut gérer le délai ici)

        if ($newsletter->scheduled_at) {
            SendNewsletterJob::dispatch($newsletter)->delay($newsletter->scheduled_at);
        }
        else {
            SendNewsletterJob::dispatch($newsletter);
        }
    }
}
