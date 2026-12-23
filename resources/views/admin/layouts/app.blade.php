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
    <div class="min-h-screen flex">
        <!-- Mobile Sidebar Backdrop -->
        <div id="admin-sidebar-backdrop" class="fixed inset-0 bg-[#16202E]/40 z-40 hidden lg:hidden"></div>

        <!-- Left Sidebar -->
        <aside
            id="admin-sidebar"
            class="fixed lg:sticky top-0 left-0 z-50 h-screen w-60 bg-white border-r border-[#E3E8EF] flex flex-col shrink-0 -translate-x-full lg:translate-x-0 transition-transform duration-200"
        >
            <!-- Brand -->
            <div class="h-16 px-4 flex items-center justify-between border-b border-[#E3E8EF] shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 font-bold text-base text-[#16202E]">
                    <img
                        src="{{ asset('logo.png') }}"
                        alt="VictorShop"
                        class="w-8 h-8 rounded-[8px] object-cover border border-[#E3E8EF] shrink-0"
                    >
                    <span>VictorShop <span class="text-[#0068FF]">Admin</span></span>
                </a>
                <button
                    type="button"
                    id="admin-sidebar-close"
                    aria-label="Đóng menu"
                    class="lg:hidden w-8 h-8 inline-flex items-center justify-center rounded-[8px] text-[#16202E]/70 hover:bg-[#F5F7FA] cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <!-- Navigation Groups -->
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-sm">
                <div>
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-[8px] font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}"
                    >
                        <span>Tổng quan</span>
                    </a>
                </div>

                <div>
                    <p class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#16202E]/45">Bán hàng</p>
                    <div class="space-y-1">
                        <a
                            href="{{ route('admin.orders.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-[8px] font-medium transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}"
                        >
                            <span>Đơn hàng</span>
                        </a>
                        <a
                            href="{{ route('admin.customers.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-[8px] font-medium transition-colors {{ request()->routeIs('admin.customers.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}"
                        >
                            <span>Khách hàng</span>
                        </a>
                        <a
                            href="{{ route('admin.leads.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-[8px] font-medium transition-colors {{ request()->routeIs('admin.leads.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}"
                        >
                            <span>Lượt bấm Zalo</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#16202E]/45">Sản phẩm</p>
                    <div class="space-y-1">
                        <a
                            href="{{ route('admin.services.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-[8px] font-medium transition-colors {{ request()->routeIs('admin.services.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}"
                        >
                            <span>Dịch vụ & Giá</span>
                        </a>
                        <a
                            href="{{ route('admin.categories.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-[8px] font-medium transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}"
                        >
                            <span>Nhóm dịch vụ</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#16202E]/45">Hệ thống</p>
                    <div class="space-y-1">
                        <a
                            href="{{ route('admin.faqs.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-[8px] font-medium transition-colors {{ request()->routeIs('admin.faqs.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}"
                        >
                            <span>FAQ</span>
                        </a>
                        <a
                            href="{{ route('admin.settings.edit') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-[8px] font-medium transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-[#0068FF] text-white font-semibold' : 'text-[#16202E]/80 hover:text-[#16202E] hover:bg-[#F5F7FA]' }}"
                        >
                            <span>Cài đặt</span>
                        </a>
                    </div>
                </div>
            </nav>

            @if(config('app.storefront_enabled', false))
                <!-- Sidebar Footer -->
                <div class="p-3 border-t border-[#E3E8EF] shrink-0">
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        class="w-full inline-flex items-center justify-center gap-1.5 h-9 px-3 text-xs font-semibold text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] hover:border-[#0068FF] rounded-[8px] transition-colors"
                    >
                        <span>Xem trang khách</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            @endif
        </aside>

        <!-- Main Column -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Minimal Top Header -->
            <header class="h-16 bg-white border-b border-[#E3E8EF] sticky top-0 z-30 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        id="admin-sidebar-open"
                        aria-label="Mở menu"
                        class="lg:hidden w-9 h-9 inline-flex items-center justify-center rounded-[8px] border border-[#E3E8EF] text-[#16202E] hover:border-[#0068FF] cursor-pointer shrink-0"
                    >
                        ☰
                    </button>
                    <span class="text-sm font-semibold text-[#16202E]/80 truncate">
                        @yield('title', 'Quản trị')
                    </span>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                    <span class="hidden sm:inline-block text-xs text-[#16202E]/70 font-medium">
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
            </header>

            <main class="flex-1 w-full max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-7">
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
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            const openBtn = document.getElementById('admin-sidebar-open');
            const closeBtn = document.getElementById('admin-sidebar-close');

            function openMenu() {
                if (!sidebar || !backdrop) return;
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            }

            function closeMenu() {
                if (!sidebar || !backdrop) return;
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }

            if (openBtn) openBtn.addEventListener('click', openMenu);
            if (closeBtn) closeBtn.addEventListener('click', closeMenu);
            if (backdrop) backdrop.addEventListener('click', closeMenu);
        })();
    </script>
</body>
</html>
