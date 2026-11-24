<?php

namespace App\Services\Client;

use App\Repositories\Client\JobApplicationRepository;
use App\Repositories\Client\JobPostRepository;
use App\Repositories\Client\UserRepository;
use App\Notifications\JobAppliedNotification;
use App\Notifications\JobApplicationStatusNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Exception;

class JobApplicationService
{
    protected JobApplicationRepository $applicationRepository;
    protected JobPostRepository $jobPostRepository;
    protected UserRepository $userRepository;

    public function __construct(
        JobApplicationRepository $applicationRepository,
        JobPostRepository $jobPostRepository,
        UserRepository $userRepository
    ) {
        $this->applicationRepository = $applicationRepository;
        $this->jobPostRepository = $jobPostRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Submit a job application.
     */
    public function applyJob(int $userId, array $data)
    {
        $jobPostId = $data['job_post_id'];

        // Ensure user has updated their phone number contact
        $user = $this->userRepository->find($userId);
        if (!$user || empty($user->phone)) {
            throw new Exception('Bạn cần cập nhật số điện thoại liên hệ trong trang cá nhân trước khi ứng tuyển.');
        }

        // 1. Verify job post exists and is published
        $jobPost = $this->jobPostRepository->find($jobPostId);
        if (!$jobPost || $jobPost->status !== 'published') {
            throw new Exception('Bài viết tuyển dụng không tồn tại hoặc không còn nhận đơn ứng tuyển.');
        }

        // Check if job expired
        if ($jobPost->expires_at && $jobPost->expires_at->isPast()) {
            throw new Exception('Hạn ứng tuyển cho công việc này đã kết thúc.');
        }

        // 2. Check if user already applied
        if ($this->applicationRepository->hasApplied($userId, $jobPostId)) {
            throw new Exception('Bạn đã nộp đơn ứng tuyển cho công việc này trước đó.');
        }

        // 3. Handle resume upload
        $resumePath = null;
        if (isset($data['use_profile_cv']) && $data['use_profile_cv']) {
            if (empty($user->cv_path)) {
                throw new Exception('Bạn chưa có CV lưu trên hồ sơ cá nhân. Vui lòng tải CV từ máy lên.');
            }
            $resumePath = $user->cv_path;
        } elseif (isset($data['resume']) && $data['resume'] instanceof UploadedFile) {
            $file = $data['resume'];
            // Store resume file securely on public disk (can be customized)
            $resumePath = $file->store('resumes', 'public');
        } else {
            throw new Exception('Vui lòng tải lên tài liệu CV (resume) của bạn.');
        }

        // 4. Save job application details
        $application = $this->applicationRepository->save([
            'user_id' => $userId,
            'job_post_id' => $jobPostId,
            'resume_path' => $resumePath,
            'cover_letter' => $data['cover_letter'] ?? null,
            'status' => 'pending'
        ]);

        // 5. Send notification to the recruiter (job poster)
        if (!empty($jobPost->user_id)) {
            $recruiter = $this->userRepository->find($jobPost->user_id);
            $worker = $this->userRepository->find($userId);
            if ($recruiter && $worker) {
                $recruiter->notify(new JobAppliedNotification($application, $worker));
            }
        }

        return $application;
    }

    /**
     * Get applications of a user.
     */
    public function getUserApplications(int $userId, int $perPage = 10)
    {
        return $this->applicationRepository->getUserApplications($userId, $perPage);
    }

    /**
     * Update application status (Employer: accepted/rejected/done, Worker: cancelled).
     */
    public function updateApplicationStatus(int $userId, int $applicationId, string $status)
    {
        // Find application
        $application = $this->applicationRepository->find($applicationId);
        if (!$application) {
            throw new Exception('Hồ sơ ứng tuyển không tồn tại.');
        }

        // Find associated job post
        $jobPost = $this->jobPostRepository->find($application->job_post_id);
        if (!$jobPost) {
            throw new Exception('Tin tuyển dụng không tồn tại.');
        }

        $isEmployer = ($jobPost->user_id === $userId);
        $isApplicant = ($application->user_id === $userId);

        // Employer statuses: accepted, reviewed, rejected, done
        $employerStatuses = ['reviewed', 'accepted', 'rejected', 'done'];
        // Worker statuses: cancelled
        $workerStatuses = ['cancelled'];

        if (in_array($status, $employerStatuses)) {
            if (!$isEmployer) {
                throw new Exception('Bạn không có quyền cập nhật trạng thái cho hồ sơ này.');
            }
        } elseif (in_array($status, $workerStatuses)) {
            if (!$isApplicant) {
                throw new Exception('Bạn không có quyền hủy hồ sơ này.');
            }
            // Worker can only cancel when status is pending
            if ($application->status !== 'pending') {
                throw new Exception('Chỉ có thể hủy đơn khi trạng thái đang là "chờ duyệt".');
            }
        } else {
            throw new Exception('Trạng thái không hợp lệ.');
        }

        // Update status
        $application = $this->applicationRepository->update($applicationId, [
            'status' => $status
        ]);

        // Send notification to the candidate (worker) when employer changes status
        if (in_array($status, $employerStatuses)) {
            $candidate = $this->userRepository->find($application->user_id);
            if ($candidate) {
                $candidate->notify(new JobApplicationStatusNotification($application, $jobPost));
            }
        }

        return $application;
    }

    /**
     * Get all applications across the employer's job posts.
     */
    public function getEmployerApplications(int $userId, ?string $status, int $perPage = 15)
    {
        return $this->applicationRepository->getEmployerApplications($userId, $status, $perPage);
    }

    /**
     * Get applications for a specific job post of the employer.
     */
    public function getEmployerJobApplications(int $userId, int $jobId)
    {
        $jobPost = $this->jobPostRepository->find($jobId);
        if (!$jobPost) {
            throw new Exception('Tin tuyển dụng không tồn tại hoặc bạn không có quyền truy cập.', 403);
        }

        if ($jobPost->user_id !== $userId) {
            throw new Exception('Tin tuyển dụng không tồn tại hoặc bạn không có quyền truy cập.', 403);
        }

        $applications = $this->applicationRepository->getApplicationsByJobId($jobId);

        return [
            'job' => $jobPost,
            'applications' => $applications,
        ];
    }
}


