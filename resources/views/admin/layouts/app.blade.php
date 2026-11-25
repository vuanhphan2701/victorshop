<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title', 'Admin') — VictorShop Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F7FA] text-[#16202E] antialiased">
    <!-- Top Admin Bar: Full-width, 3 balanced columns (Brand Left | Navigation Center | Actions Right), single row on desktop -->
    <header class="bg-white border-b border-[#E3E8EF] sticky top-0 z-30">
        <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between gap-4">
                <!-- Left: Brand -->
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 font-bold text-base sm:text-lg text-[#16202E] shrink-0">
                    <img
                        src="{{ asset('logo.png') }}"
                        alt="VictorShop"
                        class="w-9 h-9 rounded-[8px] object-cover border border-[#E3E8EF] shrink-0"
                    >
                    <span class="whitespace-nowrap">VictorShop <span class="text-[#0068FF]">Admin</span></span>
                </a>

                <!-- Center: Main Navigation (evenly spaced, never wraps onto second line on desktop) -->
                <nav class="hidden lg:flex items-center justify-center gap-1 xl:gap-2 text-sm font-medium flex-1">
                    <a href="{{ route('admin.dashboard') }}" class="whitespace-nowrap px-3 py-2 rounded-[8px] transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}">
                        Tổng quan
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="whitespace-nowrap px-3 py-2 rounded-[8px] transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}">
                        Nhóm dịch vụ
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="whitespace-nowrap px-3 py-2 rounded-[8px] transition-colors {{ request()->routeIs('admin.services.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}">
                        Dịch vụ & Giá
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="whitespace-nowrap px-3 py-2 rounded-[8px] transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}">
                        Đơn hàng
                    </a>
                    <a href="{{ route('admin.leads.index') }}" class="whitespace-nowrap px-3 py-2 rounded-[8px] transition-colors {{ request()->routeIs('admin.leads.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}">
                        Lượt bấm Zalo
                    </a>
                    <a href="{{ route('admin.faqs.index') }}" class="whitespace-nowrap px-3 py-2 rounded-[8px] transition-colors {{ request()->routeIs('admin.faqs.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}">
                        FAQ
                    </a>
                    <a href="{{ route('admin.settings.edit') }}" class="whitespace-nowrap px-3 py-2 rounded-[8px] transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}">
                        Cài đặt
                    </a>
                </nav>

                <!-- Right: Storefront Link, User Email & Logout -->
                <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        class="inline-flex items-center gap-1.5 h-9 px-3 text-xs font-semibold text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] hover:border-[#0068FF] rounded-[8px] whitespace-nowrap transition-colors"
                    >
                        <span>Xem trang khách</span>
                        <span aria-hidden="true">↗</span>
                    </a>

                    <span class="hidden xl:inline-block text-xs text-[#16202E]/70 font-medium whitespace-nowrap">
                        {{ auth()->user()?->email }}
                    </span>

                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button
                            type="submit"
                            class="h-9 px-3 text-xs font-semibold text-[#16202E] bg-white border border-[#E3E8EF] rounded-[8px] hover:border-red-500 hover:text-red-600 whitespace-nowrap transition-colors cursor-pointer"
                        >
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </div>

            <!-- Tablet & Mobile Horizontal Nav -->
            <nav class="flex lg:hidden items-center gap-1.5 overflow-x-auto no-scrollbar py-2.5 border-t border-[#E3E8EF] text-xs font-medium">
                <a href="{{ route('admin.dashboard') }}" class="shrink-0 px-3 py-1.5 rounded-[6px] {{ request()->routeIs('admin.dashboard') ? 'bg-[#0068FF] text-white font-semibold' : 'bg-[#F5F7FA] text-[#16202E]' }}">Tổng quan</a>
                <a href="{{ route('admin.categories.index') }}" class="shrink-0 px-3 py-1.5 rounded-[6px] {{ request()->routeIs('admin.categories.*') ? 'bg-[#0068FF] text-white font-semibold' : 'bg-[#F5F7FA] text-[#16202E]' }}">Nhóm dịch vụ</a>
                <a href="{{ route('admin.services.index') }}" class="shrink-0 px-3 py-1.5 rounded-[6px] {{ request()->routeIs('admin.services.*') ? 'bg-[#0068FF] text-white font-semibold' : 'bg-[#F5F7FA] text-[#16202E]' }}">Dịch vụ & Giá</a>
                <a href="{{ route('admin.orders.index') }}" class="shrink-0 px-3 py-1.5 rounded-[6px] {{ request()->routeIs('admin.orders.*') ? 'bg-[#0068FF] text-white font-semibold' : 'bg-[#F5F7FA] text-[#16202E]' }}">Đơn hàng</a>
                <a href="{{ route('admin.leads.index') }}" class="shrink-0 px-3 py-1.5 rounded-[6px] {{ request()->routeIs('admin.leads.*') ? 'bg-[#0068FF] text-white font-semibold' : 'bg-[#F5F7FA] text-[#16202E]' }}">Lượt bấm Zalo</a>
                <a href="{{ route('admin.faqs.index') }}" class="shrink-0 px-3 py-1.5 rounded-[6px] {{ request()->routeIs('admin.faqs.*') ? 'bg-[#0068FF] text-white font-semibold' : 'bg-[#F5F7FA] text-[#16202E]' }}">FAQ</a>
                <a href="{{ route('admin.settings.edit') }}" class="shrink-0 px-3 py-1.5 rounded-[6px] {{ request()->routeIs('admin.settings.*') ? 'bg-[#0068FF] text-white font-semibold' : 'bg-[#F5F7FA] text-[#16202E]' }}">Cài đặt</a>
            </nav>
        </div>
    </header>

    <main class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('status'))
            <div class="mb-6 bg-white border border-[#0068FF] text-[#16202E] px-4 py-3 rounded-[10px] text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-white border border-red-500 text-red-700 px-4 py-3 rounded-[10px] text-sm">
                <p class="font-semibold mb-1">Vui lòng kiểm tra lại dữ liệu:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
