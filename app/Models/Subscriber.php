<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

/**
 * Modèle Subscriber (Abonné à la newsletter).
 *
 * Représente un abonné inscrit via le formulaire public.
 * Implémente le système de Double Opt-in (RGPD) via un jeton de vérification.
 *
 * @property int $id
 * @property string $email
 * @property string|null $name
 * @property bool $is_active
 * @property string|null $token
 * @property \Illuminate\Support\Carbon|null $confirmed_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Subscriber extends Model
{
    use HasFactory;

    /**
     * Attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'name',
        'is_active',
        'token',
        'confirmed_at',
    ];

    /**
     * Conversions de types (casts).
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active'    => 'boolean',
        'confirmed_at' => 'datetime',
    ];

    // ─── Lifecycle ────────────────────────────────────────────────────────────

    /**
     * Génère automatiquement un jeton de désabonnement à la création.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $subscriber): void {
            if (empty($subscriber->token)) {
                $subscriber->token = Str::random(64);
            }
        });
    }

    // ─── Relations ────────────────────────────────────────────────────────────

    /**
     * Segments (tags) attribués à cet abonné.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    /**
     * Filtre les abonnés actifs (ayant confirmé via Double Opt-in).
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Recherche par email ou nom.
     */
    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $q) use ($search): void {
            $q->where('email', 'like', "%{$search}%")
              ->orWhere('name', 'like', "%{$search}%");
        });
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    /**
     * Retourne le nom d'affichage (nom complet ou préfixe de l'email).
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->name ?? explode('@', $this->email)[0];
    }
}
