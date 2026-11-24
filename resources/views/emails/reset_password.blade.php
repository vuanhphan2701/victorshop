@extends('emails.layouts.app')

@section('title', 'Đặt lại mật khẩu')

@section('content')
    <h2 style="margin-top: 0; margin-bottom: 20px; font-size: 20px; color: #00b14f; font-weight: 700; text-align: center; text-transform: uppercase; letter-spacing: 0.5px;">Yêu cầu đặt lại mật khẩu</h2>

    <div class="greeting">Xin chào {{ $notifiable->name }},</div>
    <p>Bạn nhận được email này vì chúng tôi đã nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn trên hệ thống MicroJob.</p>
    <p>Vui lòng click vào nút bên dưới để tiến hành thiết lập lại mật khẩu mới:</p>

    <div class="btn-container">
        <a href="{{ $url }}" class="btn btn-primary" target="_blank">Đặt Lại Mật Khẩu</a>
    </div>

    <div class="info-card">
        <p style="margin: 0 0 8px 0;"><strong>Lưu ý:</strong></p>
        <ul style="margin: 0; padding-left: 20px; line-height: 1.5;">
            <li>Liên kết đặt lại mật khẩu này sẽ hết hạn sau <strong>60 phút</strong>.</li>
            <li>Nếu bạn không thực hiện yêu cầu này, vui lòng bỏ qua email này. Mật khẩu cũ của bạn vẫn sẽ được giữ nguyên và bảo mật.</li>
        </ul>
    </div>

    <p style="font-size: 12px; color: #94a3b8; line-height: 1.5; word-break: break-all;">
        Nếu nút bấm ở trên không hoạt động, bạn có thể copy và paste liên kết dưới đây vào trình duyệt: <br>
        <a href="{{ $url }}" style="color: #00b14f; text-decoration: underline;">{{ $url }}</a>
    </p>
@endsection