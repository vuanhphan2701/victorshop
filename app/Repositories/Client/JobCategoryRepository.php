<?php

namespace App\Repositories\Client;

use App\Models\JobCategory;
use Core\Repositories\BaseRepository;

class JobCategoryRepository extends BaseRepository
{
    protected string $model = JobCategory::class;

    /**
     * Get active job categories sorted.
     */
    public function getActiveCategories()
    {
        return $this->model::where('is_active', true)
            ->withCount(['jobPosts' => function ($query) {
                $query->where('status', 'published')
                      ->where(function ($q) {
                          $q->whereNull('expires_at')
                            ->orWhere('expires_at', '>', now());
                      });
            }])
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }
}
