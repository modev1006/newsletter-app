<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\NewsletterPublicController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\TrackingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ─── Routes Publiques ─────────────────────────────────────────────────────────

// Page d'accueil / Formulaire d'inscription Landing Page
Route::get('/', [SubscriberController::class, 'index'])->name('home');

// Inscription sécurisée (protection anti-spam / limitation de débit)
Route::post('/subscribe', [SubscriberController::class, 'store'])
    ->name('subscribe')
    ->middleware('throttle:6,1');

// Désabonnement définitif via lien pied-de-page (Conformité RGPD)
Route::get('/unsubscribe/{token}', [SubscriberController::class, 'unsubscribe'])
    ->name('unsubscribe')
    ->where('token', '[A-Za-z0-9]{64}');

// Validation du processus Double Opt-in
Route::get('/verify/{token}', [SubscriberController::class, 'verify'])
    ->name('verify')
    ->where('token', '[A-Za-z0-9]{64}');

// ─── Authentification (Breeze) ────────────────────────────────────────────────
require __DIR__ . '/auth.php';

// ─── Administration (Accès Restreint) ─────────────────────────────────────────

Route::get('/admin', [AdminController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified'])
    ->group(function (): void {

        // Abonnés
        Route::get('/subscribers', [AdminSubscriberController::class, 'index'])->name('subscribers.index');
        Route::delete('/subscribers/{subscriber}', [AdminSubscriberController::class, 'destroy'])->name('subscribers.destroy');
        Route::get('/subscribers/export', [AdminSubscriberController::class, 'export'])->name('subscribers.export');
        Route::post('/subscribers/audience-count', [AdminSubscriberController::class, 'audienceCount'])->name('subscribers.audience-count');
        Route::patch('/subscribers/{subscriber}/tags', [AdminSubscriberController::class, 'updateTags'])->name('subscribers.update-tags');

        // Segmentation (Tags)
        Route::get('/tags', [TagController::class, 'index'])->name('tags.index');
        Route::post('/tags', [TagController::class, 'store'])->name('tags.store');
        Route::delete('/tags/{tag}', [TagController::class, 'destroy'])->name('tags.destroy');

        // Campagnes de Newsletters
        Route::get('/newsletters', [NewsletterController::class, 'index'])->name('newsletters.index');
        Route::get('/newsletters/create', [NewsletterController::class, 'create'])->name('newsletters.create');
        Route::post('/newsletters', [NewsletterController::class, 'store'])->name('newsletters.store');
        Route::get('/newsletters/{newsletter}', [NewsletterController::class, 'show'])->name('newsletters.show');
    });

// ─── Archives et Analytique ───────────────────────────────────────────────────

Route::get('/archives', [NewsletterPublicController::class, 'index'])->name('archives.index');
Route::get('/archives/{newsletter:slug}', [NewsletterPublicController::class, 'show'])->name('archives.show');

// Pixels de tracking cachés envoyés dans les Mails
Route::get('/t/open/{newsletter}/{subscriber}', [TrackingController::class, 'open'])
    ->name('tracking.open')
    ->middleware('signed');

Route::get('/t/click/{newsletter}/{subscriber}', [TrackingController::class, 'click'])
    ->name('tracking.click')
    ->middleware('signed');
