<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Core\Response;

class AdminJobApplicationController extends Controller
{
    /**
     * Lấy danh sách lịch sử ứng tuyển của User đang đăng nhập
     */
    public function index(Request $request)
    {
        $user = auth('api')->user();
        if (!$user) {
            return Response::error('Vui lòng đăng nhập.', 401);
        }

        // Tải kèm thông tin bài viết tuyển dụng
        $applications = JobApplication::with('jobPost')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return Response::success($applications, 'Lấy danh sách lịch sử ứng tuyển thành công.');
    }

    /**
     * Xử lý nộp hồ sơ ứng tuyển (Upload CV)
     */
    public function store(Request $request)
    {
        $user = auth('api')->user();
        if (!$user) {
            return Response::error('Vui lòng đăng nhập để ứng tuyển.', 401);
        }

        $validated = $request->validate([
            'job_post_id' => 'required|exists:job_posts,id',
            'cover_letter' => 'nullable|string',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120', // Tối đa 5MB
        ]);

        // Tránh ứng tuyển trùng lặp
        $exists = JobApplication::where('user_id', $user->id)
            ->where('job_post_id', $request->job_post_id)
            ->exists();

        if ($exists) {
            return Response::error('Bạn đã nộp hồ sơ cho công việc này rồi.', 400);
        }

        // Upload File
        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('resumes', $filename, 'public'); // Lưu vào storage/app/public/resumes
        } else {
            return Response::error('Không tìm thấy file CV.', 400);
        }

        $application = JobApplication::create([
            'user_id' => $user->id,
            'job_post_id' => $request->job_post_id,
            'cover_letter' => $request->cover_letter,
            'resume_path' => Storage::url($path), // Trả về link công khai
            'status' => 'pending',
        ]);

        return Response::success($application, 'Nộp đơn ứng tuyển thành công!', 201);
    }
}
