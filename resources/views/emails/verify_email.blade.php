@extends('emails.layouts.app')

@section('title', 'Xác thực tài khoản')

@section('styles')
    <style>
        .otp-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 30px 20px;
            margin: 25px 0;
            text-align: center;
        }

        .otp-code {
            font-size: 32px;
            font-weight: 800;
            color: #00b14f;
            letter-spacing: 8px;
            margin: 10px 0;
            font-family: 'Courier New', Courier, monospace;
        }

        .otp-label {
            font-size: 12px;
            text-transform: uppercase;
            font-weight: bold;
            color: #64748b;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
    </style>
@endsection

@section('content')
    <h2 style="margin-top: 0; margin-bottom: 20px; font-size: 20px; color: #00b14f; font-weight: 700; text-align: center; text-transform: uppercase; letter-spacing: 0.5px;">Xác thực tài khoản</h2>

    <div class="greeting">Xin chào {{ $notifiable->name }},</div>
    <p>Cảm ơn bạn đã lựa chọn MicroJob. Để hoàn tất quy trình xác thực địa chỉ email và truy cập vào hệ thống, vui lòng nhập mã xác thực OTP dưới đây:</p>

    <div class="otp-card">
        <div class="otp-label">Mã OTP của bạn là</div>
        <div class="otp-code">{{ $otp }}</div>
        <p style="font-size: 13px; color: #64748b; margin: 10px 0 0 0;">Mã này có hiệu lực trong vòng <strong>15 phút</strong>.</p>
    </div>

    <p style="font-size: 14px; color: #475569; line-height: 1.5;">Nếu bạn không thực hiện đăng ký tài khoản trên MicroJob, bạn có thể bỏ qua email này một cách an toàn. Mật khẩu và thông tin tài khoản của bạn sẽ không bị ảnh hưởng.</p>
@endsection