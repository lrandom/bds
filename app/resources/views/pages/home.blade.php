@extends('layouts.app')

@section('title', 'BDS Cho Thuê Cao Cấp - Trang chủ')

@section('content')
@php
    $homeBanners = \App\Models\Banner::active()->where('position', 'home')->get();
    $hotProducts = \App\Models\Product::active()->hot()->with(['media', 'category', 'province'])->limit(6)->get();
    $latestProducts = \App\Models\Product::active()->latest()->with(['media', 'category', 'province'])->limit(6)->get();
    $provinces = \App\Models\Province::all();
    $categories = \App\Models\Category::all();
@endphp

<!-- Hero / Banner Section -->
<section class="relative w-full overflow-hidden bg-[#1a2b4a]"
         x-data="{
             current: 0,
             total: {{ max($homeBanners->count(), 1) }},
             init() {
                 if (this.total > 1) {
                     setInterval(() => {
                         this.current = (this.current + 1) % this.total;
                     }, 5000);
                 }
             }
         }">

    <!-- Slides -->
    <div class="relative h-[480px] md:h-[620px]">
        @if($homeBanners->isNotEmpty())
            @foreach($homeBanners as $index => $banner)
                <div class="absolute inset-0 transition-opacity duration-1000"
                     :class="current === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 z-0'">
                    @if($banner->link)<a href="{{ $banner->link }}" class="block w-full h-full">@endif
                        <img src="{{ asset('storage/' . $banner->image_path) }}"
                             alt="{{ $banner->title }}"
                             class="w-full h-full object-cover">
                    @if($banner->link)</a>@endif
                </div>
            @endforeach
        @else
            <!-- Fallback elegant gradient background -->
            <div class="absolute inset-0 bg-gradient-to-br from-[#1a2b4a] via-[#243763] to-[#0f1d33]"></div>
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;0.02&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        @endif

        <!-- Overlay -->
        <div class="absolute inset-0 hero-overlay z-20"></div>

        <!-- Content -->
        <div class="absolute inset-0 z-30 flex flex-col items-center justify-center text-center px-4">
            <p class="section-label mb-3 tracking-[0.2em]">Bất động sản cao cấp</p>
            <h1 class="text-4xl md:text-6xl font-bold text-white leading-tight mb-4 drop-shadow-lg">
                BDS CHO THUÊ
                <span class="block text-[#c9a84c]">CAO CẤP</span>
            </h1>
            <p class="text-white/70 text-base md:text-lg max-w-xl mb-10">
                Khám phá hàng nghìn bất động sản cho thuê chất lượng cao trên toàn quốc
            </p>

            <!-- Search Bar -->
            <form action="{{ route('listing') }}" method="GET"
                  class="flex flex-col sm:flex-row gap-0 w-full max-w-2xl shadow-2xl">
                <select name="province_id"
                        class="flex-1 px-4 py-3.5 bg-white text-[#2d3748] text-sm font-medium outline-none border-0 appearance-none"
                        style="min-width:0;">
                    <option value="">Chọn tỉnh / thành phố</option>
                    @foreach($provinces as $province)
                        <option value="{{ $province->id }}">{{ $province->name }}</option>
                    @endforeach
                </select>
                <select name="category_id"
                        class="flex-1 px-4 py-3.5 bg-white text-[#2d3748] text-sm font-medium outline-none border-0 border-l border-gray-200 appearance-none"
                        style="min-width:0;">
                    <option value="">Chọn loại bất động sản</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button type="submit"
                        class="btn-primary shrink-0"
                        style="padding: 0.875rem 2rem; display:inline-flex; align-items:center; gap:0.5rem; justify-content:center; white-space:nowrap;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="flex-shrink:0;">
                        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                    </svg>
                    Tìm kiếm
                </button>
            </form>
        </div>

        <!-- Slider Dots -->
        @if($homeBanners->count() > 1)
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2 z-30">
                @foreach($homeBanners as $index => $banner)
                    <button @click="current = {{ $index }}"
                            :class="current === {{ $index }} ? 'bg-[#c9a84c] w-6' : 'bg-white/40 w-2.5'"
                            class="h-2.5 rounded-full transition-all duration-300"></button>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Stats Bar -->
<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-3 divide-x divide-gray-100">
            <div class="py-5 px-6 text-center">
                <p class="text-2xl font-bold text-[#1a2b4a]">1,200+</p>
                <p class="text-xs uppercase tracking-wider text-gray-400 mt-1">Bất động sản</p>
            </div>
            <div class="py-5 px-6 text-center">
                <p class="text-2xl font-bold text-[#1a2b4a]">63</p>
                <p class="text-xs uppercase tracking-wider text-gray-400 mt-1">Tỉnh thành</p>
            </div>
            <div class="py-5 px-6 text-center">
                <p class="text-2xl font-bold text-[#1a2b4a]">5,000+</p>
                <p class="text-xs uppercase tracking-wider text-gray-400 mt-1">Khách hàng</p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- BDS HOT Section -->
    @if($hotProducts->isNotEmpty())
    <section class="py-16">
        <div class="flex items-end justify-between mb-10">
            <div class="gold-border-section">
                <p class="section-label">Nổi bật</p>
                <h2 class="section-title">Bất Động Sản HOT</h2>
            </div>
            <a href="{{ route('listing') }}"
               class="text-[#1a2b4a] text-xs uppercase tracking-wider font-semibold hover:text-[#c9a84c] transition-colors flex items-center gap-1.5">
                Xem tất cả
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($hotProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>
    @endif

</div>

<!-- Latest Products Section — alternate bg -->
@if($latestProducts->isNotEmpty())
<section class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <div class="gold-border-section">
                <p class="section-label">Mới cập nhật</p>
                <h2 class="section-title">BDS Cho Thuê Mới Nhất</h2>
            </div>
            <a href="{{ route('listing') }}"
               class="text-[#1a2b4a] text-xs uppercase tracking-wider font-semibold hover:text-[#c9a84c] transition-colors flex items-center gap-1.5">
                Xem tất cả
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latestProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Banner -->
<section class="bg-[#1a2b4a] py-14">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <p class="section-label mb-3">Liên hệ ngay</p>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Tìm bất động sản phù hợp?</h2>
        <p class="text-white/60 mb-8 text-base">Đội ngũ tư vấn của chúng tôi luôn sẵn sàng hỗ trợ bạn 24/7</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="btn-primary">Liên hệ tư vấn</a>
            @if(\App\Models\Setting::get('hotline'))
                <a href="tel:{{ \App\Models\Setting::get('hotline') }}"
                   class="border border-[#c9a84c] text-[#c9a84c] px-6 py-3 text-sm uppercase tracking-wider font-semibold hover:bg-[#c9a84c] hover:text-white transition-all duration-200">
                    {{ \App\Models\Setting::get('hotline') }}
                </a>
            @endif
        </div>
    </div>
</section>

@endsection
