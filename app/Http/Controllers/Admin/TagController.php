<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Contrôleur pour la gestion des segments (tags).
 */
class TagController extends Controller
{
    /**
     * Liste tous les segments disponibles.
     */
    public function index(): View
    {
        $tags = Tag::withCount('subscribers')->get();

        return view('admin.tags.index', compact('tags'));
    }

    /**
     * Enregistre un nouveau segment.
     */
    public function store(StoreTagRequest $request): RedirectResponse
    {
        Tag::create($request->validated());

        return redirect()
            ->route('admin.tags.index')
            ->with('success', "Le segment a été créé avec succès.");
    }

    /**
     * Supprime un segment.
     */
    public function destroy(Tag $tag): RedirectResponse
    {
        // On ne peut pas supprimer un tag si des newsletters y sont liées ? 
        // Ou on laisse la cascade s'en charger si configuré en base.
        // Ici on va juste le supprimer.
        $tag->delete();

        return redirect()
            ->route('admin.tags.index')
            ->with('success', "Le segment a été supprimé.");
    }
}
