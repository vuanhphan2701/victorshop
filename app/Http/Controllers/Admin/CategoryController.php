<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Services\CatalogCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount('services')
            ->ordered()
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new Category([
                'is_active' => true,
                'sort_order' => (int) Category::query()->max('sort_order') + 1,
            ]),
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::query()->create($request->validated());
        CatalogCacheService::flushAll();

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Đã tạo nhóm dịch vụ mới.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
        ]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());
        CatalogCacheService::flushAll();

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Đã cập nhật nhóm dịch vụ.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->services()->withTrashed()->exists()) {
            return back()->withErrors([
                'delete' => 'Không thể xóa nhóm đang chứa dịch vụ. Vui lòng chuyển hoặc xóa các dịch vụ thuộc nhóm này trước.',
            ]);
        }

        $category->delete();
        CatalogCacheService::flushAll();

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Đã xóa nhóm dịch vụ.');
    }
}
