@extends('emails.layouts.app')

@section('title', 'Hồ sơ ứng tuyển mới')

@section('styles')
    <style>
        .cover-letter {
            background-color: #fff;
            border-left: 4px solid #00b14f;
            padding: 15px;
            font-style: italic;
            margin-top: 10px;
            font-size: 14px;
            color: #4b5563;
        }
    </style>
@endsection

@section('content')
    <h2 style="margin-top: 0; margin-bottom: 20px; font-size: 20px; color: #00b14f; font-weight: 700; text-align: center; text-transform: uppercase; letter-spacing: 0.5px;">Hồ sơ ứng tuyển mới</h2>
    <div class="greeting">Xin chào {{ $notifiable->name }},</div>
    <p>Hệ thống MicroJob xin thông báo đã nhận được hồ sơ ứng tuyển mới cho vị trí đăng tuyển của bạn.</p>

    <div class="info-card">
        <div class="info-item">
            <span class="info-label">Công việc tuyển dụng:</span>
            <span class="info-value" style="font-weight: bold; color: #00b14f;">{{ $jobPost->title }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Ứng viên:</span>
            <span class="info-value">{{ $worker->name }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Thời gian nộp:</span>
            <span class="info-value">{{ $application->created_at->format('H:i d/m/Y') }}</span>
        </div>
    </div>

    @if(!empty($application->cover_letter))
    <div class="greeting" style="font-size: 14px; margin-bottom: 5px;">Thư giới thiệu từ ứng viên:</div>
    <div class="cover-letter">
        "{{ $application->cover_letter }}"
    </div>
    @endif

    <div class="btn-container">
        <a href="{{ asset('storage/' . $application->resume_path) }}" target="_blank" class="btn" style="margin-right: 8px; margin-bottom: 10px;">Xem CV / Sơ yếu lý lịch</a>
        <a href="{{ config('app.frontend_url', 'https://microjob.website') }}/profile/{{ $worker->id }}" class="btn" style="background-color: #009e46; margin-right: 8px; margin-bottom: 10px;">Hồ Sơ Ứng Viên</a>
        <a href="{{ config('app.frontend_url', 'https://microjob.website') }}/job-posts/{{ $jobPost->slug }}" class="btn" style="background-color: #4b5563; margin-bottom: 10px;">Xem Tin Tuyển Dụng</a>
    </div>

    <p style="font-size: 14px; color: #64748b;">Bạn có thể phê duyệt hoặc từ chối hồ sơ này trực tiếp trên trang quản lý tin tuyển dụng của MicroJob.</p>
@endsection