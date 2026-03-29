<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use App\Models\NewsletterTracking;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Contrôleur responsable du suivi analytique.
 * Enregistre discrètement les ouvertures d'emails via pixels transparents et trace la redirection des clics.
 */
class TrackingController extends Controller
{
    /**
     * Comptabilise l'ouverture des emails via le chargement asynchrone d'un pixel invisible.
     * Cette action met à jour le compteur global de la newsletter ainsi que le profil métier.
     */
    public function open(Newsletter $newsletter, Subscriber $subscriber)
    {
        DB::transaction(function () use ($newsletter, $subscriber) {
            $tracking = NewsletterTracking::firstOrCreate(
                ['newsletter_id' => $newsletter->id, 'subscriber_id' => $subscriber->id]
            );

            if (!$tracking->first_opened_at) {
                $tracking->first_opened_at = now();
                $newsletter->increment('open_count');
            }

            $tracking->increment('open_count');
            $tracking->last_opened_at = now();
            $tracking->save();
        });

        // Pixel de suivi transparent en PNG 1x1 base64
        return response(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='), 200)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    /**
     * Intercepte, enregistre le clic, et redirige l'utilisateur de manière transparente vers la ressource finale.
     */
    public function click(Request $request, Newsletter $newsletter, Subscriber $subscriber)
    {
        $url = $request->get('url');

        if (!$url) {
            return abort(404);
        }

        DB::transaction(function () use ($newsletter, $subscriber) {
            $tracking = NewsletterTracking::firstOrCreate(
                ['newsletter_id' => $newsletter->id, 'subscriber_id' => $subscriber->id]
            );

            $tracking->increment('click_count');
            $newsletter->increment('click_count');
        });

        return redirect()->away($url);
    }
}
