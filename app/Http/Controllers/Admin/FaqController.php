<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\Faq;
use App\Services\CatalogCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::query()->ordered()->get();

        return view('admin.faqs.index', [
            'faqs' => $faqs,
        ]);
    }

    public function create(): View
    {
        return view('admin.faqs.form', [
            'faq' => new Faq([
                'is_active' => true,
                'sort_order' => (int) Faq::query()->max('sort_order') + 1,
            ]),
        ]);
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        Faq::query()->create($request->validated());
        CatalogCacheService::flushAll();

        return redirect()
            ->route('admin.faqs.index')
            ->with('status', 'Đã thêm câu hỏi thường gặp mới.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', [
            'faq' => $faq,
        ]);
    }

    public function update(FaqRequest $request, Faq $faq): RedirectResponse
    {
        $faq->update($request->validated());
        CatalogCacheService::flushAll();

        return redirect()
            ->route('admin.faqs.index')
            ->with('status', 'Đã cập nhật câu hỏi thường gặp.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();
        CatalogCacheService::flushAll();

        return redirect()
            ->route('admin.faqs.index')
            ->with('status', 'Đã xóa câu hỏi thường gặp.');
    }
}
