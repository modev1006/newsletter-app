<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubscriberRequest;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Services\SubscriberService;

/**
 * Contrôleur gérant les intéractions publiques liées aux abonnés.
 * Pilote l'inscription via le landing, la vérification du double opt-in et le désabonnement.
 */
class SubscriberController extends Controller
{
    /**
     * Initialise le contrôleur en injectant le service de gestion des abonnés.
     */
    public function __construct(
        protected SubscriberService $subscriberService
    ) {}

    /**
     * Affiche la page d'accueil (Landing Page + Formulaire web).
     */
    public function index(): View
    {
        return view('welcome');
    }

    /**
     * Enregistre un nouvel abonné (Etape 1 du double opt-in).
     *
     * @param StoreSubscriberRequest $request Contient l'email validé
     */
    public function store(StoreSubscriberRequest $request): RedirectResponse
    {
        $this->subscriberService->register($request->validated());

        return redirect()
            ->route('home')
            ->with('success', '✅ Un email de confirmation vient de vous être envoyé. Veuillez cliquer sur le lien inclus pour activer votre compte.');
    }

    /**
     * Vérifie et active l'abonnement suite à la réception de l'email (Etape 2 du double opt-in).
     *
     * @param string $token Jeton unique généré à l'inscription
     */
    public function verify(string $token): RedirectResponse
    {
        $this->subscriberService->verify($token);

        return redirect()
            ->route('home')
            ->with('success', '✅ Votre inscription est à présent finalisée! Bienvenue parmi nous.');
    }

    /**
     * Traite la demande de désabonnement provenant de la balise du pied de page d'un email.
     *
     * @param string $token Jeton unique associé au compte
     */
    public function unsubscribe(string $token): RedirectResponse
    {
        $this->subscriberService->unsubscribe($token);

        return redirect()
            ->route('home')
            ->with('info', 'Vous avez été désabonné avec succès (droit à l\'oubli respecté).');
    }
}
