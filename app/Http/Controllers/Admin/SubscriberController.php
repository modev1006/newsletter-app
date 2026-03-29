<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use App\Models\Tag;
use App\Services\AudienceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

/**
 * Contrôleur d'administration pour la gestion de la base d'abonnés.
 */
class SubscriberController extends Controller
{
    /**
     * Injecte le service requis.
     */
    public function __construct(
        protected AudienceService $audienceService
    ) {}

    /**
     * Affiche l'annuaire paginé avec options de filtrage et barre de recherche.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $subscribers = Subscriber::query()
            ->with('tags') // Eager loading pour prévenir le N+1
            ->when($search, fn($q) => $q->search($search))
            ->when($status === 'active', fn($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn($q) => $q->where('is_active', false))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalCount  = Subscriber::count();
        $activeCount = Subscriber::active()->count();
        $allTags     = Tag::all();

        return view('admin.subscribers.index', compact(
            'subscribers',
            'totalCount',
            'activeCount',
            'search',
            'allTags'
        ));
    }

    /**
     * Supprime définitivement un abonné du système.
     */
    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        $email = $subscriber->email;
        $subscriber->delete();

        return redirect()
            ->route('admin.subscribers.index')
            ->with('success', "L'abonné {$email} a été supprimé.");
    }

    /**
     * Exporte la base de données intégrale des abonnés au format CSV.
     * Utilise le chunking via Cursor() pour éviter les dépassements mémoire.
     */
    public function export(): StreamedResponse
    {
        $filename = 'subscribers_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function (): void {
            $handle = fopen('php://output', 'w');

            // Ajout du BOM UTF-8 pour la compatibilité avec Excel natif
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['ID', 'Nom', 'Email', 'Actif', 'Inscrit le'], ';');

            // Optimisation RAM : lecture ligne par ligne de la BDD
            foreach (Subscriber::orderBy('id')->cursor() as $row) {
                fputcsv($handle, [
                    $row->id,
                    $row->name ?? '',
                    $row->email,
                    $row->is_active ? 'Oui' : 'Non',
                    $row->created_at->format('d/m/Y H:i'),
                ], ';');
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Met à jour les tags rattachés à un profil d'abonné.
     */
    public function updateTags(Request $request, Subscriber $subscriber): RedirectResponse
    {
        $validated = $request->validate([
            'tag_ids'   => ['nullable', 'array'],
            'tag_ids.*' => ['exists:tags,id'],
        ]);

        $subscriber->tags()->sync($validated['tag_ids'] ?? []);

        return back()->with('success', "Les segments de {$subscriber->email} ont été mis à jour.");
    }

    /**
     * Recalcule à la volée la taille de l'audience pour un empilement de segments donnés (AJAX).
     */
    public function audienceCount(Request $request): JsonResponse
    {
        $tagIds = $request->input('tag_ids', []);
        $count  = $this->audienceService->getCount($tagIds);

        return response()->json([
            'count' => $count,
        ]);
    }
}
