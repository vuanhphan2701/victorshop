@extends('emails.layouts.app')

@section('title', 'Kết quả ứng tuyển công việc')

@section('content')
    @if($status === 'accepted')
    <h2 style="margin-top: 0; margin-bottom: 20px; font-size: 20px; color: #00b14f; font-weight: 700; text-align: center; text-transform: uppercase; letter-spacing: 0.5px;">Hồ sơ của bạn đã được duyệt!</h2>
    @else
    <h2 style="margin-top: 0; margin-bottom: 20px; font-size: 20px; color: #64748b; font-weight: 700; text-align: center; text-transform: uppercase; letter-spacing: 0.5px;">Kết quả hồ sơ ứng tuyển</h2>
    @endif
    <div class="greeting">Xin chào {{ $notifiable->name }},</div>

    <p>Nhà tuyển dụng đã cập nhật trạng thái hồ sơ ứng tuyển của bạn cho vị trí tuyển dụng dưới đây:</p>

    <div class="info-card">
        <div class="info-item">
            <span class="info-label">Vị trí ứng tuyển:</span>
            <span class="info-value" style="font-weight: bold; color: #00b14f;">{{ $jobPost->title }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Công ty / Tổ chức:</span>
            <span class="info-value">{{ $jobPost->company_name ?? 'Tuyển dụng cá nhân' }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Trạng thái hiện tại:</span>
            @if($status === 'accepted')
            <span class="status-badge accepted">Được duyệt / Chấp nhận</span>
            @else
            <span class="status-badge rejected">Từ chối hồ sơ</span>
            @endif
        </div>
    </div>

    @if($status === 'accepted')
    <p>Chúc mừng bạn! Nhà tuyển dụng rất ấn tượng với hồ sơ của bạn và muốn trao đổi sâu hơn. Vui lòng kiểm tra email thường xuyên hoặc liên hệ trực tiếp để chuẩn bị cho các bước tiếp theo.</p>
    @else
    <p>Cảm ơn bạn đã quan tâm và dành thời gian ứng tuyển vào vị trí này. Mặc dù lần này chưa phù hợp, thông tin của bạn đã được lưu lại trong hệ thống của nhà tuyển dụng cho các cơ hội tiếp theo trong tương lai. Chúc bạn sớm tìm được công việc như ý!</p>
    @endif

    <div class="btn-container">
        <a href="{{ config('app.frontend_url', 'https://microjob.website') }}/job-posts/{{ $jobPost->slug }}" class="btn btn-primary" style="margin-right: 8px;">Xem Chi Tiết Công Việc</a>
        <a href="{{ config('app.frontend_url', 'https://microjob.website') }}" class="btn {{ $status === 'accepted' ? 'accepted' : 'rejected' }}">Truy cập MicroJob</a>
    </div>
@endsection