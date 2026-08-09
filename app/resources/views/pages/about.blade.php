@extends('layouts.app')

@section('title', 'Giới thiệu')

@section('content')

<!-- Hero Banner -->
<div class="relative overflow-hidden bg-[#1a2b4a]" style="height:260px;">
    <div class="absolute inset-0 bg-linear-to-br from-[#1a2b4a] via-[#243763] to-[#0f1d33]"></div>
    <div class="absolute inset-0" style="background-image:radial-gradient(circle at 30% 50%, rgba(201,168,76,0.08) 0%, transparent 60%)"></div>
    <div class="absolute inset-0 hero-overlay"></div>
    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
        <p class="section-label mb-2">Về chúng tôi</p>
        <h1 class="text-3xl md:text-4xl font-bold text-white drop-shadow-lg">Giới Thiệu</h1>
        <nav class="flex items-center gap-2 text-white/50 text-xs mt-4 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-[#c9a84c] transition-colors">Trang chủ</a>
            <span>/</span>
            <span class="text-[#c9a84c]">Giới thiệu</span>
        </nav>
    </div>
</div>

<!-- Content -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

    <!-- Values strip -->
    <div class="grid grid-cols-3 gap-0 mb-14 border border-gray-100 bg-white shadow-sm">
        <div class="py-8 px-6 text-center border-r border-gray-100">
            <div class="w-10 h-10 bg-[#1a2b4a] flex items-center justify-center mx-auto mb-3">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" class="text-[#c9a84c]">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
            </div>
            <p class="text-[#1a2b4a] font-bold text-sm uppercase tracking-wider">Uy tín</p>
        </div>
        <div class="py-8 px-6 text-center border-r border-gray-100">
            <div class="w-10 h-10 bg-[#1a2b4a] flex items-center justify-center mx-auto mb-3">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" class="text-[#c9a84c]">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
            </div>
            <p class="text-[#1a2b4a] font-bold text-sm uppercase tracking-wider">An toàn</p>
        </div>
        <div class="py-8 px-6 text-center">
            <div class="w-10 h-10 bg-[#1a2b4a] flex items-center justify-center mx-auto mb-3">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" class="text-[#c9a84c]">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
            </div>
            <p class="text-[#1a2b4a] font-bold text-sm uppercase tracking-wider">Chuyên nghiệp</p>
        </div>
    </div>

    <div class="gold-border-section mb-8">
        <p class="section-label">Câu chuyện</p>
        <h2 class="section-title">Về BDS Cho Thuê</h2>
    </div>

    <div class="prose max-w-none prose-navy text-gray-600 leading-relaxed">
        {!! \App\Models\Setting::get('intro_content', '<p>Chào mừng đến với BDS Cho Thuê - nền tảng kết nối người thuê và chủ nhà hàng đầu tại Việt Nam.</p>') !!}
    </div>

    <!-- CTA -->
    <div class="mt-12 pt-10 border-t border-gray-200 flex flex-col sm:flex-row items-center gap-4">
        <a href="{{ route('listing') }}" class="btn-primary">Xem bất động sản</a>
        <a href="{{ route('contact') }}" class="btn-navy">Liên hệ tư vấn</a>
    </div>

</div>
@endsection
