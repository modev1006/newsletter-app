<?php

namespace App\Services;

use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Builder;

/**
 * Service gérant le calcul de l'audience (segmentation).
 */
class AudienceService
{
    /**
     * Calcule le nombre d'abonnés actifs correspondant à un ensemble de tags.
     *
     * @param array $tagIds Liste des IDs de tags
     * @return int
     */
    public function getCount(array $tagIds = []): int
    {
        $query = Subscriber::active();

        if (!empty($tagIds)) {
            $query->whereHas('tags', function (Builder $q) use ($tagIds) {
                $q->whereIn('tags.id', $tagIds);
            });
        }

        return $query->count();
    }
}
