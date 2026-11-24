<?php

namespace App\Repositories\Client;

use App\Models\JobApplication;
use Core\Repositories\BaseRepository;

class JobApplicationRepository extends BaseRepository
{
    protected string $model = JobApplication::class;

    /**
     * Check if a user has already applied for a specific job post.
     */
    public function hasApplied(int $userId, int $jobPostId): bool
    {
        return $this->model::where('user_id', $userId)
            ->where('job_post_id', $jobPostId)
            ->exists();
    }

    /**
     * Get a user's job applications with pagination and job post information.
     */
    public function getUserApplications(int $userId, int $perPage = 10)
    {
        return $this->model::with(['jobPost.category', 'jobPost.user'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get applications for employer's job posts with optional status filter.
     */
    public function getEmployerApplications(int $userId, ?string $status, int $perPage = 15)
    {
        $query = $this->model::whereHas('jobPost', fn($q) => $q->where('user_id', $userId))
            ->with(['jobPost:id,title,location', 'user:id,name,email,phone,avatar,cv_path']);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get all applications for a specific job post.
     */
    public function getApplicationsByJobId(int $jobId)
    {
        return $this->model::where('job_post_id', $jobId)
            ->with(['user:id,name,email,phone,city,province,avatar,cv_path,rating,is_verified'])
            ->orderBy('created_at', 'desc')
            ->get();
    }
}

