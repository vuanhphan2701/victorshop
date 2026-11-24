<?php

namespace App\Services\Client;

use App\Repositories\Client\JobPostRepository;
use Exception;

class JobPostService
{
    protected JobPostRepository $jobPostRepository;

    public function __construct(JobPostRepository $jobPostRepository)
    {
        $this->jobPostRepository = $jobPostRepository;
    }

    /**
     * Get list of published job posts with filters and search.
     */
    public function getPublishedJobs(array $filters, int $perPage = 10)
    {
        return $this->jobPostRepository->getPublishedJobs($filters, $perPage);
    }

    /**
     * Get published job post detail.
     */
    public function getJobDetail($identifier, ?int $userId = null)
    {
        $job = $this->jobPostRepository->findPublishedBySlugOrId($identifier);

        if (!$job) {
            throw new Exception('Bài viết tuyển dụng không tồn tại hoặc đã bị ẩn.');
        }

        $hasApplied = false;
        if ($userId) {
            $hasApplied = $job->jobApplications()->where('user_id', $userId)->exists();
        }
        $job->has_applied = $hasApplied;

        return $job;
    }

    /**
     * Create a new job post.
     */
    public function createJob(int $userId, array $data)
    {
        $data['user_id'] = $userId;
        // Employer can choose draft or published; default to published
        if (!isset($data['status']) || !in_array($data['status'], ['draft', 'published'])) {
            $data['status'] = 'published';
        }
        
        // If no expires_at is provided, default to 30 days from now
        if (empty($data['expires_at'])) {
            $data['expires_at'] = now()->addDays(30);
        }

        $data['slug'] = \Illuminate\Support\Str::slug($data['title']) . '-' . uniqid();
        return $this->jobPostRepository->save($data);
    }

    /**
     * Update an existing job post.
     */
    public function updateJob(int $userId, int $jobId, array $data)
    {
        $job = $this->jobPostRepository->find($jobId);
        
        if (!$job) {
            throw new Exception('Bài viết tuyển dụng không tồn tại.');
        }

        if ($job->user_id !== $userId) {
            throw new Exception('Bạn không có quyền chỉnh sửa bài viết này.');
        }

        // If title is changing, generate a new slug
        if (isset($data['title']) && $data['title'] !== $job->title) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['title']) . '-' . uniqid();
        }

        return $this->jobPostRepository->update($jobId, $data);
    }

    /**
     * Delete an existing job post.
     */
    public function deleteJob(int $userId, int $jobId)
    {
        $job = $this->jobPostRepository->find($jobId);

        if (!$job) {
            throw new Exception('Bài viết tuyển dụng không tồn tại.');
        }

        if ($job->user_id !== $userId) {
            throw new Exception('Bạn không có quyền xóa bài viết này.');
        }

        $this->jobPostRepository->delete($jobId);
        return true;
    }
}
