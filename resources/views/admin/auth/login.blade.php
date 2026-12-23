<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Đăng nhập Quản trị — VictorShop</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-[#F5F7FA] text-[#16202E] px-4">
    <div class="w-full max-w-md bg-white border border-[#E3E8EF] rounded-[12px] p-6 sm:p-8">
        <div class="mb-6 text-center">
            @if(config('app.storefront_enabled', false))
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 font-bold text-xl text-[#16202E]">
                    <img
                        src="{{ asset('logo.png') }}"
                        alt="VictorShop"
                        class="w-10 h-10 rounded-[10px] object-cover border border-[#E3E8EF] shrink-0"
                    >
                    <span>VictorShop</span>
                </a>
            @else
                <div class="inline-flex items-center gap-2.5 font-bold text-xl text-[#16202E]">
                    <img
                        src="{{ asset('logo.png') }}"
                        alt="VictorShop"
                        class="w-10 h-10 rounded-[10px] object-cover border border-[#E3E8EF] shrink-0"
                    >
                    <span>VictorShop</span>
                </div>
            @endif
            <h1 class="text-lg font-bold text-[#16202E] mt-3">
                Đăng nhập khu quản trị
            </h1>
            <p class="text-xs text-[#16202E]/70 mt-1">
                Quản lý dịch vụ, bảng giá, đơn hàng và thống kê lượt bấm Zalo.
            </p>
        </div>

        @if(session('status'))
            <div class="mb-4 p-3 rounded-[8px] bg-[#F5F7FA] border border-[#0068FF] text-xs font-medium text-[#16202E]">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded-[8px] bg-white border border-red-500 text-xs text-red-700">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4" onsubmit="const btn = this.querySelector('button[type=submit]'); if (btn.disabled) return false; btn.disabled = true; btn.textContent = 'Đang đăng nhập...';">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-[#16202E] mb-1">
                    Email quản trị
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-[#16202E] mb-1">
                    Mật khẩu
                </label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-sm text-[#16202E]/80 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="rounded border-[#E3E8EF] text-[#0068FF]">
                    <span>Ghi nhớ đăng nhập</span>
                </label>
            </div>

            <button
                type="submit"
                class="w-full h-11 bg-[#0068FF] hover:bg-[#0055D4] text-white font-semibold text-sm rounded-[8px] transition-colors cursor-pointer"
            >
                Đăng nhập
            </button>
        </form>

        @if(config('app.storefront_enabled', false))
            <div class="mt-6 pt-4 border-t border-[#E3E8EF] text-center">
                <a href="{{ route('home') }}" class="text-xs text-[#16202E]/70 hover:text-[#0068FF]">
                    Quay về trang chủ VictorShop
                </a>
            </div>
        @endif
    </div>
</body>
</html>
