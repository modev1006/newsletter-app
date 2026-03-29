<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle NewsletterTracking (Suivi des newsletters)
 * C'est l'espion qui enregistre qui a ouvert ou cliqué sur les emails.
 */
class NewsletterTracking extends Model
{
    // Indique à Laravel le nom exact de la table dans la base de données
    protected $table = 'newsletter_tracking';

    protected $fillable = [
        'newsletter_id',
        'subscriber_id',
        'first_opened_at',
        'last_opened_at',
        'open_count',
        'click_count',
    ];

    protected $casts = [
        'first_opened_at' => 'datetime',
        'last_opened_at' => 'datetime',
        'open_count' => 'integer',
        'click_count' => 'integer',
    ];

    /**
     * Relation : Quelle est la newsletter concernée ?
     */
    public function newsletter(): BelongsTo
    {
        return $this->belongsTo(Newsletter::class);
    }

    /**
     * Relation : Quel est l'abonné qui a fait l'action (ouvert/cliqué) ?
     */
    public function subscriber(): BelongsTo
    {
        return $this->belongsTo(Subscriber::class);
    }
}
