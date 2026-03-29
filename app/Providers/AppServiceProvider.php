<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

/**
 * Fournisseur de services principal de l'application.
 * Configure le framework Laravel, les règles de sécurité métier et initialise les écouteurs d'événements.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Enregistrement des composants du système.
     * Connecte les événements métier à leurs écouteurs asynchrones.
     */
    public function register(): void
    {
        \Illuminate\Support\Facades\Event::listen(
            \App\Events\SubscriberRegistered::class,
            \App\Listeners\SendVerificationEmail::class
        );

        \Illuminate\Support\Facades\Event::listen(
            \App\Events\NewsletterDispatched::class,
            \App\Listeners\DispatchNewsletterJob::class
        );
    }

    /**
     * Séquence d'amorçage.
     * Initialise les configurations de sécurité, de pagination et d'optimisation de base de données.
     */
    public function boot(): void
    {
        Paginator::useTailwind();

        // Sécurité en mode de développement: Blocage préventif des mauvaises pratiques Eloquent ORM
        Model::shouldBeStrict(!$this->app->isProduction());

        // Politiques de sécurité dynamiques pour les mots de passe
        Password::defaults(function () {
            return $this->app->isProduction()
                ? Password::min(8)->mixedCase()->letters()->numbers()
                : Password::min(8);
        });

        // Suivi et alerte des requêtes de base de données chronophages
        if (!$this->app->isProduction()) {
            DB::whenQueryingForLongerThan(500, function (): void {
                Log::warning('Slow query detected: Review necessary for missing index or table lock issues.');
            });
        }
    }
}
