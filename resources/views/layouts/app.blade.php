@php
    $siteName = \App\Models\Setting::getValue('site_name', config('app.name', 'VictorShop'));
    $zaloPhone = \App\Models\Setting::getValue('zalo_phone', '0901809114');
    $footerText = \App\Models\Setting::getValue('footer_text', 'VictorShop là đơn vị bán dịch vụ độc lập, tên và nhãn hiệu thuộc về chủ sở hữu tương ứng.');
    $metaTitle = trim($__env->yieldContent('title')) ?: ($siteName . ' — Tài khoản & Phần mềm bản quyền giá tốt');
    $metaDescription = trim($__env->yieldContent('meta_description')) ?: \App\Models\Setting::getValue('hero_subtitle', 'Cung cấp các gói dịch vụ và tài khoản số bản quyền, bảo hành uy tín, nhận tài khoản nhanh trong ngày qua Zalo.');
    $canonicalUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
    $ogImage = trim($__env->yieldContent('og_image')) ?: asset('logo.png');
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">

    <!-- Open Graph / SEO -->
    <meta property="og:locale" content="vi_VN">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:image" content="{{ $ogImage }}">

    <!-- Fonts: Be Vietnam Pro -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-[#16202E] antialiased selection:bg-[#0068FF] selection:text-white">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-[#0068FF] focus:text-white focus:px-4 focus:py-2 focus:rounded-[8px]">
        Chuyển đến nội dung chính
    </a>

    @include('partials.header', [
        'siteName' => $siteName,
        'zaloPhone' => $zaloPhone,
    ])

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer', [
        'siteName' => $siteName,
        'zaloPhone' => $zaloPhone,
        'footerText' => $footerText,
    ])

    @include('partials.floating-zalo', [
        'zaloPhone' => $zaloPhone,
    ])

    @include('partials.zalo-checkout-modal', [
        'zaloPhone' => $zaloPhone,
    ])
</body>
</html>
