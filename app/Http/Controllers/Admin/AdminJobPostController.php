<?php

namespace App\Http\Controllers\Admin;

use Core\Controllers\BaseController;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Core\Response;

/**
 * Controller quản lý bài đăng tuyển dụng dành cho Admin
 */
class AdminJobPostController extends BaseController
{
    /**
     * Lấy danh sách bài đăng có phân trang và lọc dữ liệu
     */
    public function index(Request $request)
    {
        $query = JobPost::with('category');

        // Lọc theo danh mục nếu có
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Lọc theo trạng thái (draft, published...)
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Tìm kiếm theo từ khóa (tiêu đề, tên công ty, địa điểm)
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Thực hiện phân trang (mặc định 15 bài mỗi trang)
        $posts = $query->orderBy('created_at', 'desc')->paginate($request->per_page ?? 15);
        
        return Response::success($posts, 'Lấy danh sách bài đăng thành công');
    }

    /**
     * Tạo bài đăng tuyển dụng mới
     */
    public function store(Request $request)
    {
        // Xác thực dữ liệu bài đăng
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:job_categories,id',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'company_name' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'job_type' => 'required|in:full-time,part-time,contract,freelance,internship',
            'experience_level' => 'required|string|max:255',
            'vacancies' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published,expired,archived',
            'is_featured' => 'boolean',
            'expires_at' => 'nullable|date',
        ]);

        // Tạo slug duy nhất cho bài đăng
        $validated['slug'] = Str::slug($validated['title']) . '-' . uniqid();

        $post = JobPost::create($validated);
        
        return Response::success($post, 'Tạo bài đăng thành công', 201);
    }

    /**
     * Xem chi tiết một bài đăng cụ thể
     */
    public function show(JobPost $jobPost)
    {
        // Tải kèm thông tin danh mục để hiển thị
        $jobPost->load('category');
        return Response::success($jobPost, 'Lấy chi tiết bài đăng thành công');
    }

    /**
     * Cập nhật thông tin bài đăng tuyển dụng
     */
    public function update(Request $request, JobPost $jobPost)
    {
        // Xác thực dữ liệu cần cập nhật
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'category_id' => 'sometimes|required|exists:job_categories,id',
            'description' => 'sometimes|required|string',
            'requirements' => 'nullable|string',
            'company_name' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'job_type' => 'sometimes|required|in:full-time,part-time,contract,freelance,internship',
            'experience_level' => 'sometimes|required|string|max:255',
            'vacancies' => 'nullable|string|max:255',
            'status' => 'sometimes|required|in:draft,published,expired,archived',
            'is_featured' => 'boolean',
            'expires_at' => 'nullable|date',
        ]);

        // Cập nhật lại slug nếu tiêu đề thay đổi
        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . uniqid();
        }

        $jobPost->update($validated);
        
        return Response::success($jobPost, 'Cập nhật bài đăng thành công');
    }

    /**
     * Xóa bài đăng khỏi hệ thống
     */
    public function destroy(JobPost $jobPost)
    {
        $jobPost->delete();
        
        return Response::success(null, 'Xóa bài đăng thành công', 204);
    }
}
