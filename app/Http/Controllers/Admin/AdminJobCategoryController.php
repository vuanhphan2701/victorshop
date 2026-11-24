<?php

namespace App\Http\Controllers\Admin;

use Core\Controllers\BaseController;
use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Core\Response;

/**
 * Controller quản lý danh mục công việc dành cho Admin
 */
class AdminJobCategoryController extends BaseController
{
    /**
     * Lấy danh sách tất cả các danh mục
     * Bao gồm cả số lượng bài viết trong mỗi danh mục
     */
    public function index(Request $request)
    {
        $categories = JobCategory::withCount('jobPosts')
            ->orderBy('sort_order', 'asc')
            ->get();
            
        return Response::success($categories, 'Lấy danh sách danh mục thành công');
    }

    /**
     * Lưu một danh mục mới vào database
     */
    public function store(Request $request)
    {
        // Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        // Tạo slug từ tên danh mục
        $validated['slug'] = Str::slug($validated['name']);
        
        $category = JobCategory::create($validated);
        
        return Response::success($category, 'Tạo danh mục thành công', 201);
    }

    /**
     * Xem chi tiết một danh mục
     */
    public function show(JobCategory $jobCategory)
    {
        return Response::success($jobCategory, 'Lấy thông tin danh mục thành công');
    }

    /**
     * Cập nhật thông tin danh mục
     */
    public function update(Request $request, JobCategory $jobCategory)
    {
        // Kiểm tra dữ liệu cập nhật
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        // Nếu thay đổi tên thì cập nhật lại slug
        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $jobCategory->update($validated);
        
        return Response::success($jobCategory, 'Cập nhật danh mục thành công');
    }

    /**
     * Xóa danh mục khỏi hệ thống
     */
    public function destroy(JobCategory $jobCategory)
    {
        $jobCategory->delete();
        
        return Response::success(null, 'Xóa danh mục thành công', 204);
    }
}
