<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

/**
 * Modèle Tag (Segment de ciblage).
 *
 * Permet de segmenter les abonnés et de cibler les newsletters
 * vers des groupes spécifiques via une relation many-to-many.
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $color
 */
class Tag extends Model
{
    use HasFactory;

    /**
     * Attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'color',
    ];

    // ─── Lifecycle ────────────────────────────────────────────────────────────

    /**
     * Génère automatiquement un slug à la création.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $tag): void {
            if (empty($tag->slug)) {
                $tag->slug = Str::slug($tag->name);
            }
        });
    }

    // ─── Relations ────────────────────────────────────────────────────────────

    /**
     * Abonnés associés à ce segment.
     */
    public function subscribers(): BelongsToMany
    {
        return $this->belongsToMany(Subscriber::class);
    }

    /**
     * Newsletters ciblées sur ce segment.
     */
    public function newsletters(): BelongsToMany
    {
        return $this->belongsToMany(Newsletter::class);
    }
}
