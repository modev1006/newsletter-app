<?php

use App\Models\Newsletter;
use App\Models\Subscriber;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Display newsletter & subscriber stats.
 */
Artisan::command('newsletter:stats', function () {
    $totalSubs    = Subscriber::count();
    $activeSubs   = Subscriber::active()->count();
    $totalSent    = Newsletter::withStatus('sent')->count();
    $sendingNow   = Newsletter::withStatus('sending')->count();

    $this->table(
        ['Métrique', 'Valeur'],
        [
            ['Total abonnés',       $totalSubs],
            ['Abonnés actifs',      $activeSubs],
            ['Newsletters envoyées', $totalSent],
            ['En cours d\'envoi',   $sendingNow],
        ]
    );
})->purpose('Display newsletter statistics');

/**
 * Clean up inactive (unsubscribed) subscribers older than 90 days.
 */
Artisan::command('newsletter:cleanup {--days=90}', function () {
    $days    = (int) $this->option('days');
    $deleted = Subscriber::where('is_active', false)
        ->where('updated_at', '<', now()->subDays($days))
        ->delete();

    $this->info("✅ {$deleted} abonnés inactifs supprimés (inactifs depuis plus de {$days} jours).");
})->purpose('Remove inactive subscribers older than X days');

// ─── Scheduled tasks ──────────────────────────────────────────────────────────
Schedule::command('newsletter:cleanup --days=90')->monthly();
Schedule::command('newsletters:send-scheduled')->everyMinute();
