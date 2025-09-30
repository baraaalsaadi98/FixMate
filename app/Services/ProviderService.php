<?php

namespace App\Services;

use App\Models\ServiceProvider;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProviderService
{
    public function search(array $filters): LengthAwarePaginator
    {
        $q = ServiceProvider::query()
            ->with(['category','subcategory','state','city','tags'])
            ->where('status', 'active');

        if (!empty($filters['q'])) {
            $term = $filters['q'];
            $q->where(function ($x) use ($term) {
                $x->where('provider_name', 'like', "%$term%")
                  ->orWhere('shop_name', 'like', "%$term%")
                  ->orWhere('description', 'like', "%$term%");
            });
        }
        foreach (['category_id','subcategory_id','state_id','city_id'] as $f) {
            if (!empty($filters[$f])) $q->where($f, $filters[$f]);
        }
        if (!empty($filters['tag_id'])) {
            $q->whereHas('tags', fn($t)=> $t->where('tags.id', $filters['tag_id']));
        }

        if (($filters['sort'] ?? null) === 'views') $q->orderByDesc('views_count');
        else $q->latest();

        $perPage = (int)($filters['per_page'] ?? 15);
        return $q->paginate($perPage);
    }

    public function incrementViews(ServiceProvider $provider): void
    {
        $provider->increment('views_count');
    }
}
