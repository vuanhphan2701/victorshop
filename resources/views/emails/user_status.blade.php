@extends('emails.layouts.app')

@section('title', 'Cập nhật trạng thái tài khoản - Microjob')

@section('content')
    <div class="greeting">Xin chào {{ $notifiable->name }},</div>

    <p style="margin-top: 0; color: #475569; font-size: 15px;">Chúng tôi gửi email này để thông báo về việc cập nhật trạng thái tài khoản của bạn trên hệ thống MicroJob.</p>

    @if($status === 'active')
        <div class="status-container status-active">
            <div class="status-title">Tài khoản đã hoạt động trở lại</div>
            <p class="status-desc">Chúc mừng! Tài khoản của bạn đã được kích hoạt lại và hiện đang ở trạng thái hoạt động bình thường.</p>
        </div>
        
        <p style="font-size: 15px; color: #475569;">Bây giờ bạn có thể đăng nhập, ứng tuyển công việc hoặc đăng tuyển các vị trí mới trên MicroJob mà không gặp bất kỳ giới hạn nào.</p>
    @elseif($status === 'suspended')
        <div class="status-container status-suspended">
            <div class="status-title">Tài khoản bị tạm đình chỉ</div>
            <p class="status-desc">Tài khoản của bạn đã bị tạm dừng hoạt động trên hệ thống MicroJob do một số vi phạm điều khoản dịch vụ.</p>
        </div>

        <table class="info-table">
            @if($suspended_until)
                <tr>
                    <td class="info-label">Thời hạn tạm khóa:</td>
                    <td class="info-value" style="font-weight: 700; color: #d97706;">Đến ngày {{ $suspended_until }}</td>
                </tr>
            @endif
            @if($reason)
                <tr>
                    <td class="info-label">Lý do từ hệ thống:</td>
                    <td class="info-value">{{ $reason }}</td>
                </tr>
            @endif
        </table>

        <p style="font-size: 15px; color: #475569;">Sau khi kết thúc thời hạn tạm khóa nêu trên, tài khoản của bạn sẽ tự động hoạt động trở lại bình thường. Vui lòng lưu ý tuân thủ đúng quy định hoạt động của hệ thống.</p>
    @elseif($status === 'banned')
        <div class="status-container status-banned">
            <div class="status-title">Tài khoản bị khóa vĩnh viễn</div>
            <p class="status-desc">Chúng tôi rất tiếc phải thông báo rằng tài khoản của bạn đã bị khóa vĩnh viễn do vi phạm nghiêm trọng chính sách cộng đồng và quy chế hoạt động của MicroJob.</p>
        </div>

        @if($reason)
            <table class="info-table">
                <tr>
                    <td class="info-label">Lý do khóa tài khoản:</td>
                    <td class="info-value">{{ $reason }}</td>
                </tr>
            </table>
        @endif

        <p style="font-size: 15px; color: #475569;">Mọi thông tin liên quan đến tài khoản này đã được vô hiệu hóa vĩnh viễn. Bạn sẽ không thể tiếp tục truy cập hoặc đăng ký lại bằng thông tin cũ này nữa.</p>
    @endif

    <div class="action-container">
        @if($status === 'active')
            <a href="{{ config('app.frontend_url', 'https://microjob.website') }}" class="btn btn-active">Đăng Nhập MicroJob</a>
        @elseif($status === 'suspended')
            <a href="{{ config('app.frontend_url', 'https://microjob.website') }}/terms" class="btn btn-suspended">Xem Điều Khoản Dịch Vụ</a>
        @elseif($status === 'banned')
            <a href="mailto:support@microjob.vn" class="btn btn-banned">Liên Hệ Hỗ Trợ</a>
        @endif
    </div>

    <p class="support-text">
        Nếu bạn cho rằng đây là một sự nhầm lẫn hoặc cần hỗ trợ thêm thông tin chi tiết, vui lòng trả lời trực tiếp email này hoặc gửi yêu cầu về bộ phận hỗ trợ của chúng tôi tại <a href="mailto:support@microjob.vn" style="color: #00b14f; text-decoration: none; font-weight: bold;">support@microjob.vn</a>.
    </p>
@endsection
