@extends('layouts.app')

@section('title', 'Liên hệ')

@section('content')

<!-- Hero Banner -->
<div class="relative overflow-hidden bg-[#1a2b4a]" style="height:260px;">
    <div class="absolute inset-0 bg-linear-to-br from-[#1a2b4a] via-[#243763] to-[#0f1d33]"></div>
    <div class="absolute inset-0" style="background-image:radial-gradient(circle at 80% 50%, rgba(201,168,76,0.08) 0%, transparent 60%)"></div>
    <div class="absolute inset-0 hero-overlay"></div>
    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
        <p class="section-label mb-2">Hỗ trợ</p>
        <h1 class="text-3xl md:text-4xl font-bold text-white drop-shadow-lg">Liên Hệ</h1>
        <nav class="flex items-center gap-2 text-white/50 text-xs mt-4 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-[#c9a84c] transition-colors">Trang chủ</a>
            <span>/</span>
            <span class="text-[#c9a84c]">Liên hệ</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

        <!-- Contact Info -->
        <div>
            <div class="gold-border-section mb-8">
                <p class="section-label">Thông tin</p>
                <h2 class="section-title">Liên hệ với chúng tôi</h2>
            </div>
            <p class="text-gray-500 text-sm leading-relaxed mb-8">
                Đội ngũ tư vấn của chúng tôi luôn sẵn sàng hỗ trợ bạn tìm kiếm bất động sản phù hợp nhất. Liên hệ ngay hôm nay!
            </p>

            <div class="space-y-5">

                @if(\App\Models\Setting::get('hotline'))
                <div class="flex items-start gap-5">
                    <div class="w-12 h-12 bg-[#1a2b4a] flex items-center justify-center shrink-0">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" class="text-[#c9a84c]">
                            <path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1-9.4 0-17-7.6-17-17 0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-gray-400 font-semibold mb-1">Hotline</p>
                        <a href="tel:{{ \App\Models\Setting::get('hotline') }}"
                           class="text-xl font-bold text-[#1a2b4a] hover:text-[#c9a84c] transition-colors">
                            {{ \App\Models\Setting::get('hotline') }}
                        </a>
                    </div>
                </div>
                @endif

                @if(\App\Models\Setting::get('email'))
                <div class="flex items-start gap-5">
                    <div class="w-12 h-12 bg-[#1a2b4a] flex items-center justify-center shrink-0">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" class="text-[#c9a84c]">
                            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-gray-400 font-semibold mb-1">Email</p>
                        <a href="mailto:{{ \App\Models\Setting::get('email') }}"
                           class="text-lg font-semibold text-[#1a2b4a] hover:text-[#c9a84c] transition-colors">
                            {{ \App\Models\Setting::get('email') }}
                        </a>
                    </div>
                </div>
                @endif

                @if(\App\Models\Setting::get('address'))
                <div class="flex items-start gap-5">
                    <div class="w-12 h-12 bg-[#1a2b4a] flex items-center justify-center shrink-0">
                        <svg width="14" height="18" fill="currentColor" viewBox="0 0 24 24" class="text-[#c9a84c]">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-gray-400 font-semibold mb-1">Địa chỉ</p>
                        <p class="text-base font-semibold text-[#1a2b4a]">{{ \App\Models\Setting::get('address') }}</p>
                    </div>
                </div>
                @endif

                @if(\App\Models\Setting::get('working_hours'))
                <div class="flex items-start gap-5">
                    <div class="w-12 h-12 bg-[#1a2b4a] flex items-center justify-center shrink-0">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" class="text-[#c9a84c]">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm.5 5v5.25l4.5 2.67-.75 1.23L11 13V7h1.5z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-gray-400 font-semibold mb-1">Giờ làm việc</p>
                        <p class="text-base font-semibold text-[#1a2b4a]">{{ \App\Models\Setting::get('working_hours') }}</p>
                    </div>
                </div>
                @endif

            </div>
        </div>

        <!-- Contact Form Panel -->
        <div class="bg-white border border-gray-100 shadow-sm" style="border-radius:2px;">
            <div class="px-6 py-5 bg-[#1a2b4a]" style="border-radius:2px 2px 0 0;">
                <p class="text-[#c9a84c] text-[0.65rem] uppercase tracking-[0.15em] font-semibold">Liên lạc</p>
                <h2 class="text-white font-bold text-lg mt-0.5">Gửi tin nhắn</h2>
            </div>
            <div class="p-6">
                <livewire:frontend.contact-form />
            </div>
        </div>

    </div>
</div>
@endsection
