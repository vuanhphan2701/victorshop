<?php

namespace App\Http\Controllers\Client;

use App\Services\Client\JobPostService;
use App\Validators\Client\JobPostValidator;
use Core\Controllers\BaseController;
use Core\Response;
use Illuminate\Http\Request;

class JobPostController extends BaseController
{
    protected JobPostService $jobPostService;
    protected string $validator = JobPostValidator::class;

    public function __construct(JobPostService $jobPostService)
    {
        $this->jobPostService = $jobPostService;
    }

    /**
     * Display a listing of published job posts with filters and search.
     */
    public function index(Request $request)
    {
        try {
            $filters = $request->only([
                'search', 'category_id', 'category_slug', 'job_type', 
                'experience_level', 'location', 'is_featured', 'user_id'
            ]);
            $perPage = $request->integer('per_page', 10);
            if ($perPage < 1 || $perPage > 100) {
                $perPage = 10;
            }

            $jobs = $this->jobPostService->getPublishedJobs($filters, $perPage);
            return Response::success($jobs, 'Lấy danh sách tin tuyển dụng thành công');
        } catch (\Exception $e) {
            return Response::error('Không thể lấy danh sách tin tuyển dụng: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Display details of a specific published job post.
     */
    public function show($identifier)
    {
        try {
            $userId = null;
            try {
                $userId = auth('api')->id();
            } catch (\Exception $e) {
                // Ignore errors for guests
            }

            $job = $this->jobPostService->getJobDetail($identifier, $userId);

            return Response::success($job, 'Lấy thông tin tin tuyển dụng thành công');
        } catch (\Exception $e) {
            return Response::error($e->getMessage(), 404);
        }
    }


    /**
     * Store a new job post.
     */
    public function store(Request $request)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        $validated = $this->validate('validateStore');

        try {
            $job = $this->jobPostService->createJob($userId, $validated);
            return Response::success($job, 'Đăng tin tuyển dụng thành công', 201);
        } catch (\Exception $e) {
            return Response::error('Đăng tin tuyển dụng thất bại: ' . $e->getMessage(), 400);
        }
    }

    /**
     * Update an existing job post.
     */
    public function update(Request $request, $id)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        $validated = $this->validate('validateStore');

        try {
            $job = $this->jobPostService->updateJob($userId, (int)$id, $validated);
            return Response::success($job, 'Cập nhật tin tuyển dụng thành công');
        } catch (\Exception $e) {
            return Response::error('Cập nhật tin tuyển dụng thất bại: ' . $e->getMessage(), 400);
        }
    }

    /**
     * Update only the status of a job post (draft → published, etc.).
     */
    public function updateStatus(Request $request, $id)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        $validated = $request->validate([
            'status' => 'required|string|in:draft,published,expired,archived',
        ]);

        try {
            $job = $this->jobPostService->updateJob($userId, (int)$id, $validated);
            return Response::success($job, 'Cập nhật trạng thái tin tuyển dụng thành công');
        } catch (\Exception $e) {
            return Response::error('Cập nhật trạng thái thất bại: ' . $e->getMessage(), 400);
        }
    }

    /**
     * Delete an existing job post.
     */
    public function destroy($id)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        try {
            $this->jobPostService->deleteJob($userId, (int)$id);
            return Response::success(null, 'Xóa tin tuyển dụng thành công');
        } catch (\Exception $e) {
            return Response::error('Xóa tin tuyển dụng thất bại: ' . $e->getMessage(), 400);
        }
    }
}
