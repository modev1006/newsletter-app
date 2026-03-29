<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNewsletterRequest;
use App\Models\Newsletter;
use App\Models\Subscriber;
use App\Models\Tag;
use App\Services\NewsletterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Contrôleur d'administration pour la gestion systémique des newsletters.
 * Supervise la création, l'historique et le déclenchement des envois groupés.
 */
class NewsletterController extends Controller
{
    /**
     * Injection des dépendances pour la délégation de la logique métier.
     */
    public function __construct(
        protected NewsletterService $newsletterService
    ) {}

    /**
     * Affiche l'historique paginé des récents envois et brouillons.
     */
    public function index(): View
    {
        $newsletters = Newsletter::with('creator')
            ->latest()
            ->paginate(10);

        return view('admin.newsletters.index', compact('newsletters'));
    }

    /**
     * Interface de composition d'une nouvelle campagne d'emailing.
     */
    public function create(): View
    {
        $subscriberCount = Subscriber::active()->count();
        $tags            = Tag::all();

        return view('admin.newsletters.create', compact('subscriberCount', 'tags'));
    }

    /**
     * Valide et transfert la campagne au service métier qui planifie l'envoi en arrière-plan.
     */
    public function store(StoreNewsletterRequest $request): RedirectResponse
    {
        try {
            /** @var \App\Models\User $user */
            $user = $request->user();

            $this->newsletterService->createAndDispatch($request->validated(), $user);

            return redirect()
                ->route('admin.newsletters.index')
                ->with('success', "Campagne mise en file d'attente ! Les envois seront traités dynamiquement en arrière-plan.");
        }
        catch (\RuntimeException $e) {
            return redirect()
                ->route('admin.newsletters.create')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Affiche l'analytique et l'aperçu complet d'une campagne spécifique.
     */
    public function show(Newsletter $newsletter): View
    {
        return view('admin.newsletters.show', compact('newsletter'));
    }
}
