<?php

namespace App\Http\Controllers\Client;

use App\Services\Client\JobCategoryService;
use Core\Controllers\BaseController;
use Core\Response;

class JobCategoryController extends BaseController
{
    protected JobCategoryService $categoryService;

    public function __construct(JobCategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    /**
     * Display a listing of active job categories.
     */
    public function index()
    {
        try {
            $categories = $this->categoryService->getActiveCategories();
            return Response::success($categories, 'Lấy danh sách danh mục thành công');
        } catch (\Exception $e) {
            return Response::error('Không thể lấy danh sách danh mục: ' . $e->getMessage(), 500);
        }
    }
}
