<?php

namespace App\Http\Controllers;

use App\Enums\NewsletterStatus;
use App\Models\Newsletter;
use Illuminate\View\View;

/**
 * Contrôleur pour la vue publique des newsletters (Les Archives).
 * Permet aux visiteurs de lire les anciennes newsletters sur le site web.
 */
class NewsletterPublicController extends Controller
{
    /**
     * Affiche la liste des newsletters archivées publiques.
     */
    public function index(): View
    {
        // Récupère uniquement les newsletters publiques (is_public = vrai)
        // et qui ont déjà été envoyées (status = SENT)
        $newsletters = Newsletter::where('is_public', true)
            ->where('status', NewsletterStatus::SENT)
            ->latest('sent_at')
            ->paginate(12);

        return view('archives.index', compact('newsletters'));
    }

    /**
     * Affiche le contenu complet d'une newsletter archivée (clic sur "Lire suite").
     */
    public function show(Newsletter $newsletter): View
    {
        // Si elle n'est pas publique OU pas encore envoyée -> Erreur 404 (Page Introuvable)
        if (!$newsletter->is_public || $newsletter->status !== NewsletterStatus::SENT) {
            abort(404);
        }

        return view('archives.show', compact('newsletter'));
    }
}
