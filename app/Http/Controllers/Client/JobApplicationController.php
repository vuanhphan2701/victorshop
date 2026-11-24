<?php

namespace App\Http\Controllers\Client;

use App\Services\Client\JobApplicationService;
use App\Validators\Client\JobApplicationValidator;
use App\Models\JobPost;
use App\Models\JobApplication;
use Core\Controllers\BaseController;
use Core\Response;
use Illuminate\Http\Request;

class JobApplicationController extends BaseController
{
    protected JobApplicationService $applicationService;
    protected string $validator = JobApplicationValidator::class;

    public function __construct(JobApplicationService $applicationService)
    {
        $this->applicationService = $applicationService;
    }

    /**
     * Submit a job application.
     */
    public function apply(Request $request)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Bạn cần đăng nhập để nộp đơn ứng tuyển.', 401);
        }

        // Validate the uploaded resume, job_post_id etc.
        $this->validate('validateApply');

        try {
            $data = $request->only(['job_post_id', 'cover_letter', 'use_profile_cv']);
            $data['resume'] = $request->file('resume');
            // Cast use_profile_cv to boolean
            if (isset($data['use_profile_cv'])) {
                $data['use_profile_cv'] = filter_var($data['use_profile_cv'], FILTER_VALIDATE_BOOLEAN);
            }

            $application = $this->applicationService->applyJob($userId, $data);

            return Response::success(
                $application,
                'Đơn ứng tuyển của bạn đã được nộp thành công.',
                201
            );
        } catch (\Exception $e) {
            return Response::error('Nộp đơn ứng tuyển thất bại: ' . $e->getMessage(), 400);
        }
    }

    /**
     * Display a list of job applications submitted by the logged-in user.
     */
    public function index(Request $request)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        try {
            $perPage = $request->integer('per_page', 10);
            if ($perPage < 1 || $perPage > 100) {
                $perPage = 10;
            }

            $applications = $this->applicationService->getUserApplications($userId, $perPage);
            return Response::success($applications, 'Lấy danh sách đơn ứng tuyển thành công');
        } catch (\Exception $e) {
            return Response::error('Không thể lấy danh sách đơn ứng tuyển: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update status of a job application.
     * Employer: accepted, reviewed, rejected, done
     * Worker: uses cancel() below
     */
    public function updateStatus(Request $request, $id)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        $status = $request->input('status');
        $validStatuses = ['reviewed', 'accepted', 'rejected', 'done', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            return Response::error('Trạng thái không hợp lệ. Chỉ chấp nhận: ' . implode(', ', $validStatuses), 422);
        }

        try {
            $application = $this->applicationService->updateApplicationStatus($userId, $id, $status);
            return Response::success($application, 'Cập nhật trạng thái ứng tuyển thành công.');
        } catch (\Exception $e) {
            return Response::error('Cập nhật trạng thái thất bại: ' . $e->getMessage(), 400);
        }
    }

    /**
     * Worker cancels their own pending application.
     */
    public function cancel($id)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        try {
            $application = $this->applicationService->updateApplicationStatus($userId, $id, 'cancelled');
            return Response::success($application, 'Đã hủy đơn ứng tuyển thành công.');
        } catch (\Exception $e) {
            return Response::error('Hủy đơn thất bại: ' . $e->getMessage(), 400);
        }
    }

    /**
     * Employer: get all applications across their job posts.
     */
    public function employerApplications(Request $request)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        try {
            $perPage = $request->integer('per_page', 15);
            $status  = $request->input('status');

            $applications = $this->applicationService->getEmployerApplications($userId, $status, $perPage);

            return Response::success($applications, 'Lấy danh sách ứng viên thành công');
        } catch (\Exception $e) {
            return Response::error('Lỗi: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Employer: get applications for a specific job post.
     */
    public function employerJobApplications(Request $request, $jobId)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        try {
            $result = $this->applicationService->getEmployerJobApplications($userId, (int)$jobId);
            return Response::success($result, 'Lấy danh sách ứng viên thành công');
        } catch (\Exception $e) {
            $code = $e->getCode();
            $statusCode = ($code >= 400 && $code < 600) ? $code : 500;
            return Response::error($e->getMessage(), $statusCode);
        }
    }
}

