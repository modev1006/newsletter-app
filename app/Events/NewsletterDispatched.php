<?php

namespace App\Events;

use App\Models\Newsletter;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Événement déclenché lorsqu'une newsletter est prête à être envoyée.
 *
 * Cet événement est écouté par DispatchNewsletterJob qui lancera
 * le Job d'envoi en arrière-plan (immédiat ou différé si programmé).
 */
class NewsletterDispatched
{
    use Dispatchable, SerializesModels;

    /**
     * Crée une nouvelle instance de l'événement.
     */
    public function __construct(
        public readonly Newsletter $newsletter
    ) {}
}
