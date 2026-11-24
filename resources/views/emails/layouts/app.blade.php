<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Microjob')</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #1e293b; background-color: #f1f5f9; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 30px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
        .header { background: #f8fafc; padding: 30px 20px; text-align: center; border-bottom: 1px solid #f1f5f9; }
        .header img { height: 80px; display: inline-block; }
        .content { padding: 40px 35px; }
        .greeting { font-size: 18px; font-weight: 700; color: #0f172a; margin-bottom: 16px; }
        .footer { background-color: #f8fafc; padding: 24px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #f1f5f9; }
        .support-text { font-size: 13px; color: #64748b; margin-top: 20px; line-height: 1.5; }
        .btn-container, .action-container { text-align: center; margin-top: 35px; margin-bottom: 15px; }
        .btn { color: #ffffff !important; text-decoration: none; padding: 14px 35px; border-radius: 8px; font-weight: 700; font-size: 14px; display: inline-block; transition: background-color 0.2s; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .btn-primary { background-color: #00b14f; }
        .btn-primary:hover { background-color: #009e46; }
        .info-card { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        .info-item { margin-bottom: 10px; font-size: 14px; }
        .info-label { font-weight: 700; color: #475569; display: inline-block; width: 150px; }
        .info-value { color: #0f172a; font-weight: bold; }
        .info-table { width: 100%; border-collapse: collapse; margin-top: 25px; margin-bottom: 25px; background-color: #f8fafc; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; }
        .info-table td { padding: 14px 18px; font-size: 14px; border-bottom: 1px solid #e2e8f0; }
        .info-table tr:last-child td { border-bottom: none; }
        .info-table .info-label { width: 35%; }
        
        /* Status Badges & Containers */
        .status-container { text-align: center; margin: 30px 0; padding: 25px; border-radius: 12px; border: 1px solid; }
        .status-active { background-color: #f0fdf4; border-color: #bbf7d0; color: #166534; }
        .status-suspended { background-color: #fffbeb; border-color: #fef08a; color: #854d0e; }
        .status-banned { background-color: #fef2f2; border-color: #fecaca; color: #991b1b; }
        .status-title { font-size: 20px; font-weight: 800; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        .status-desc { font-size: 15px; line-height: 1.5; margin: 0; }
        
        .status-badge { display: inline-block; padding: 8px 16px; border-radius: 20px; font-weight: bold; font-size: 14px; margin-bottom: 20px; }
        .status-badge.accepted { background-color: #e6f7ef; color: #00b14f; border: 1px solid #ccefe0; }
        .status-badge.rejected { background-color: #f8fafc; color: #475569; border: 1px solid #e2e8f0; }
        
        /* Specific Buttons */
        .btn-active, .btn.accepted { background-color: #00b14f; }
        .btn-suspended { background-color: #d97706; }
        .btn-banned { background-color: #dc2626; }
        .btn.rejected { background-color: #64748b; }
        
        @yield('styles')
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @if(file_exists(public_path('logo.png')))
                <img src="{{ $message->embed(public_path('logo.png')) }}" alt="MicroJob Logo">
            @else
                <h1 style="color: #00b14f; margin: 0; font-weight: 800; font-size: 28px;">MicroJob</h1>
            @endif
        </div>
        <div class="content">
            @yield('content')
        </div>
        <div class="footer">
            Đây là email tự động gửi từ hệ thống MicroJob. Vui lòng không trả lời trực tiếp email này.<br>
            © {{ date('Y') }} MicroJob. All rights reserved.
        </div>
    </div>
</body>
</html>
