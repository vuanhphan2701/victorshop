<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title', 'Quản trị') — VictorShop Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F7FA] text-[#16202E] antialiased">
    <!-- Top Admin Bar -->
    <header class="bg-white border-b border-[#E3E8EF] sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-wrap items-center justify-between gap-4 py-3">
                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 font-bold text-lg text-[#16202E]">
                        <img
                            src="{{ asset('logo.png') }}"
                            alt="VictorShop"
                            class="w-8 h-8 rounded-[8px] object-cover border border-[#E3E8EF] shrink-0"
                        >
                        <span>VictorShop Quản trị</span>
                    </a>

                    <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-[8px] {{ request()->routeIs('admin.dashboard') ? 'bg-[#0068FF] text-white' : 'text-[#16202E] hover:bg-[#F5F7FA]' }}">
                            Tổng quan
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="px-3 py-1.5 rounded-[8px] {{ request()->routeIs('admin.categories.*') ? 'bg-[#0068FF] text-white' : 'text-[#16202E] hover:bg-[#F5F7FA]' }}">
                            Nhóm dịch vụ
                        </a>
                        <a href="{{ route('admin.services.index') }}" class="px-3 py-1.5 rounded-[8px] {{ request()->routeIs('admin.services.*') ? 'bg-[#0068FF] text-white' : 'text-[#16202E] hover:bg-[#F5F7FA]' }}">
                            Dịch vụ & Giá
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded-[8px] {{ request()->routeIs('admin.orders.*') ? 'bg-[#0068FF] text-white' : 'text-[#16202E] hover:bg-[#F5F7FA]' }}">
                            Đơn hàng
                        </a>
                        <a href="{{ route('admin.leads.index') }}" class="px-3 py-1.5 rounded-[8px] {{ request()->routeIs('admin.leads.*') ? 'bg-[#0068FF] text-white' : 'text-[#16202E] hover:bg-[#F5F7FA]' }}">
                            Lượt bấm Zalo
                        </a>
                        <a href="{{ route('admin.faqs.index') }}" class="px-3 py-1.5 rounded-[8px] {{ request()->routeIs('admin.faqs.*') ? 'bg-[#0068FF] text-white' : 'text-[#16202E] hover:bg-[#F5F7FA]' }}">
                            FAQ
                        </a>
                        <a href="{{ route('admin.settings.edit') }}" class="px-3 py-1.5 rounded-[8px] {{ request()->routeIs('admin.settings.*') ? 'bg-[#0068FF] text-white' : 'text-[#16202E] hover:bg-[#F5F7FA]' }}">
                            Cài đặt
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="text-xs sm:text-sm font-medium text-[#0068FF] hover:underline">
                        Xem trang khách
                    </a>
                    <span class="text-[#E3E8EF]">|</span>
                    <span class="hidden sm:inline text-xs text-[#16202E]/70">
                        {{ auth()->user()?->email }}
                    </span>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 text-xs font-semibold text-[#16202E] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] hover:border-[#0068FF] cursor-pointer">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile Nav -->
            <nav class="flex md:hidden items-center gap-1.5 overflow-x-auto no-scrollbar py-2 border-t border-[#E3E8EF] text-xs font-medium">
                <a href="{{ route('admin.dashboard') }}" class="shrink-0 px-2.5 py-1.5 rounded-[6px] {{ request()->routeIs('admin.dashboard') ? 'bg-[#0068FF] text-white' : 'bg-[#F5F7FA] text-[#16202E]' }}">Tổng quan</a>
                <a href="{{ route('admin.categories.index') }}" class="shrink-0 px-2.5 py-1.5 rounded-[6px] {{ request()->routeIs('admin.categories.*') ? 'bg-[#0068FF] text-white' : 'bg-[#F5F7FA] text-[#16202E]' }}">Nhóm</a>
                <a href="{{ route('admin.services.index') }}" class="shrink-0 px-2.5 py-1.5 rounded-[6px] {{ request()->routeIs('admin.services.*') ? 'bg-[#0068FF] text-white' : 'bg-[#F5F7FA] text-[#16202E]' }}">Dịch vụ</a>
                <a href="{{ route('admin.orders.index') }}" class="shrink-0 px-2.5 py-1.5 rounded-[6px] {{ request()->routeIs('admin.orders.*') ? 'bg-[#0068FF] text-white' : 'bg-[#F5F7FA] text-[#16202E]' }}">Đơn hàng</a>
                <a href="{{ route('admin.leads.index') }}" class="shrink-0 px-2.5 py-1.5 rounded-[6px] {{ request()->routeIs('admin.leads.*') ? 'bg-[#0068FF] text-white' : 'bg-[#F5F7FA] text-[#16202E]' }}">Leads</a>
                <a href="{{ route('admin.faqs.index') }}" class="shrink-0 px-2.5 py-1.5 rounded-[6px] {{ request()->routeIs('admin.faqs.*') ? 'bg-[#0068FF] text-white' : 'bg-[#F5F7FA] text-[#16202E]' }}">FAQ</a>
                <a href="{{ route('admin.settings.edit') }}" class="shrink-0 px-2.5 py-1.5 rounded-[6px] {{ request()->routeIs('admin.settings.*') ? 'bg-[#0068FF] text-white' : 'bg-[#F5F7FA] text-[#16202E]' }}">Cài đặt</a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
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
