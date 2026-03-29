<?php

namespace App\Models;

use App\Enums\NewsletterStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

/**
 * Modèle Newsletter (Campagne d'emailing).
 *
 * Représente une campagne envoyée aux abonnés, avec suivi de la progression,
 * segmentation par tags, et statistiques d'ouverture/clics.
 *
 * @property int $id
 * @property string $subject
 * @property string|null $slug
 * @property string $body
 * @property NewsletterStatus $status
 * @property \Illuminate\Support\Carbon|null $scheduled_at
 * @property bool $is_public
 * @property int $total_recipients
 * @property int $sent_count
 * @property int $failed_count
 * @property int $open_count
 * @property int $click_count
 * @property \Illuminate\Support\Carbon|null $sent_at
 * @property int|null $created_by
 */
class Newsletter extends Model
{
    use HasFactory;

    /**
     * Balises HTML autorisées dans le corps de la newsletter.
     */
    private const ALLOWED_TAGS = '<p><br><strong><b><em>|<i>|<u>|<ul>|<ol>|<li>|<h1>|<h2>|<h3>|<a>|<span>|<div>|<img>|<hr>|<blockquote>';

    /**
     * Attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'subject',
        'slug',
        'body',
        'status',
        'scheduled_at',
        'is_public',
        'total_recipients',
        'sent_count',
        'failed_count',
        'open_count',
        'click_count',
        'sent_at',
        'created_by',
    ];

    /**
     * Conversions de types (casts).
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status'           => NewsletterStatus::class,
        'scheduled_at'     => 'datetime',
        'is_public'        => 'boolean',
        'total_recipients' => 'integer',
        'sent_count'       => 'integer',
        'failed_count'     => 'integer',
        'open_count'       => 'integer',
        'click_count'      => 'integer',
        'sent_at'          => 'datetime',
    ];

    // ─── Lifecycle ────────────────────────────────────────────────────────────

    /**
     * Génère automatiquement un slug unique à la création.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $newsletter): void {
            if (empty($newsletter->slug)) {
                $newsletter->slug = Str::slug($newsletter->subject) . '-' . Str::random(6);
            }
        });
    }

    // ─── Mutators ─────────────────────────────────────────────────────────────

    /**
     * Nettoie le corps HTML — supprime les balises et scripts dangereux (XSS).
     */
    protected function setBodyAttribute(string $value): void
    {
        $this->attributes['body'] = strip_tags($value, self::ALLOWED_TAGS);
    }

    // ─── Relations ────────────────────────────────────────────────────────────

    /**
     * Segments (tags) ciblés par cette newsletter.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Administrateur ayant créé cette newsletter.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    /**
     * Filtre par statut.
     */
    public function scopeWithStatus(Builder $query, NewsletterStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    /**
     * Pourcentage de progression de l'envoi.
     */
    public function getProgressAttribute(): int
    {
        if ($this->total_recipients === 0) {
            return 0;
        }

        return (int) round(($this->sent_count / $this->total_recipients) * 100);
    }

    /**
     * Indique si la newsletter est en cours d'envoi.
     */
    public function getIsSendingAttribute(): bool
    {
        return $this->status === NewsletterStatus::SENDING;
    }

    /**
     * Classe CSS de couleur du badge selon le statut.
     */
    public function getStatusColorAttribute(): string
    {
        return $this->status->color();
    }

    /**
     * Libellé français du statut.
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->status->label();
    }
}
