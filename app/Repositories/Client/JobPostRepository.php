<?php

namespace App\Repositories\Client;

use App\Models\JobPost;
use Core\Repositories\BaseRepository;

class JobPostRepository extends BaseRepository
{
    protected string $model = JobPost::class;

    /**
     * Get published job post details by slug or ID with category.
     */
    public function findPublishedBySlugOrId($identifier)
    {
        $query = $this->model::with('category')->where('status', 'published');

        if (is_numeric($identifier)) {
            return $query->where('id', $identifier)->first();
        }

        return $query->where('slug', $identifier)->first();
    }

    /**
     * Search and filter published job posts for clients.
     */
    public function getPublishedJobs(array $filters, int $perPage = 10)
    {
        $query = $this->model::with('category');

        // If user_id is provided, the query is for the employer's own posts.
        // We show all statuses and bypass the expiration check so they can manage them.
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id'])
                  ->with(['jobApplications.user']);
        } else {
            // Public listing query
            $query->where('status', 'published')
                  ->where(function ($q) {
                      // Do not display expired jobs if expired date is in the past
                      $q->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                  });
        }

        // Search by keyword (title, company name, description, location, requirements)
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('company_name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('location', 'like', '%' . $search . '%')
                  ->orWhere('requirements', 'like', '%' . $search . '%');
            });
        }

        // Filter by category slug or category ID
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        } elseif (!empty($filters['category_slug'])) {
            $query->whereHas('category', function ($q) use ($filters) {
                $q->where('slug', $filters['category_slug']);
            });
        }

        // Filter by job type (full-time, part-time, contract, freelance, internship)
        if (!empty($filters['job_type'])) {
            $query->where('job_type', $filters['job_type']);
        }

        // Filter by experience level (entry, mid, senior, lead)
        if (!empty($filters['experience_level'])) {
            $query->where('experience_level', $filters['experience_level']);
        }

        // Filter by location
        if (!empty($filters['location'])) {
            $query->where('location', 'like', '%' . $filters['location'] . '%');
        }

        // Filter featured jobs first
        if (isset($filters['is_featured']) && $filters['is_featured'] !== '') {
            $query->where('is_featured', filter_var($filters['is_featured'], FILTER_VALIDATE_BOOLEAN));
        }

        // Order by featured first, then created_at desc
        return $query->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
