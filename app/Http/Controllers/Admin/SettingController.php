<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingUpdateRequest;
use App\Models\Setting;
use App\Services\CatalogCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => Setting::getAllCached(),
        ]);
    }

    public function update(SettingUpdateRequest $request): RedirectResponse
    {
        foreach ($request->validated() as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        CatalogCacheService::flushAll();

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Đã cập nhật cấu hình hệ thống.');
    }
}
