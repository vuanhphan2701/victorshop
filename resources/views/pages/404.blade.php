@extends('layouts.app')

@section('title', '404 — Không tìm thấy trang | VictorShop')

@section('content')
    <div class="max-w-xl mx-auto px-4 sm:px-6 py-16 text-center">
        <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[12px] p-8">
            <p class="text-sm font-semibold text-[#0068FF] uppercase tracking-wider">
                Lỗi 404
            </p>
            <h1 class="text-2xl font-bold text-[#16202E] mt-2">
                Trang bạn tìm không tồn tại
            </h1>
            <p class="text-sm text-[#16202E]/75 mt-2">
                Đường dẫn có thể đã thay đổi hoặc dịch vụ tạm ngừng hiển thị. Bạn có thể quay về trang chủ để tìm dịch vụ cần mua.
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center justify-center h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] transition-colors"
                >
                    Về trang chủ VictorShop
                </a>
            </div>
        </div>
    </div>
@endsection
