<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

/**
 * Contrôleur du tableau de bord d'administration.
 * Centralise les métriques et l'affichage analytique général.
 */
class AdminController extends Controller
{
    /**
     * Affiche l'interface du tableau de bord avec des statistiques rafraîchies périodiquement (15min cache TTL).
     */
    public function dashboard(): View
    {
        // Récupère ou met en cache les statistiques coûteuses pour 15 minutes, optimisant le temps de charge
        $stats = Cache::remember('admin_dashboard_stats', 60 * 15, function () {
            return [
                'total_subscribers'  => Subscriber::count(),
                'active_subscribers' => Subscriber::active()->count(),
                'total_newsletters'  => Newsletter::count(),
                'growth_rate'        => '+12%', // À brancher sur un calcul réel ultérieurement
            ];
        });

        $recentNewsletters = Newsletter::latest()->take(5)->get();
        $recentSubscribers = Subscriber::latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentNewsletters', 'recentSubscribers'));
    }
}
