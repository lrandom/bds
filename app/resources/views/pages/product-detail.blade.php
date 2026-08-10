@extends('layouts.app')

@section('title', $product->meta_title ?: $product->title)

@section('meta')
    <meta property="og:title" content="{{ $product->meta_title ?: $product->title }}">
    <meta property="og:description" content="{{ $product->meta_description ?: Str::limit(strip_tags($product->description), 160) }}">
    <meta property="og:image" content="{{ $product->cover_image }}">
    <meta property="og:type" content="article">
@endsection

@section('content')
@php
    $images = $product->getMedia('product-images');
    $hotProducts = \App\Models\Product::active()->hot()->where('id', '!=', $product->id)->with('media')->limit(5)->get();
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-gray-400 mb-8 uppercase tracking-wider">
        <a href="{{ route('home') }}" class="hover:text-[#c9a84c] transition-colors">Trang chủ</a>
        <span class="text-gray-300">/</span>
        <a href="{{ route('listing') }}" class="hover:text-[#c9a84c] transition-colors">Cho thuê</a>
        <span class="text-gray-300">/</span>
        <span class="text-[#1a2b4a] font-semibold normal-case line-clamp-1">{{ $product->title }}</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-8">

        <!-- Left Column -->
        <div class="flex-1 min-w-0">

            <!-- Title & Price (mobile prominent) -->
            <h1 class="text-2xl md:text-3xl font-bold text-[#1a2b4a] mb-2 leading-tight">{{ $product->title }}</h1>
            <p class="text-[#c9a84c] font-bold text-2xl mb-6">{{ $product->formatted_price }}</p>

            <!-- Gallery -->
            @if($images->isNotEmpty())
            <div class="mb-8">
                <a href="{{ $images->first()->getUrl() }}"
                   class="glightbox block mb-2 overflow-hidden"
                   style="border-radius:2px;"
                   data-gallery="product-gallery">
                    <img src="{{ $product->cover_image }}" alt="{{ $product->title }}"
                         class="w-full object-cover hover:opacity-95 transition-opacity duration-300"
                         style="height:420px; object-fit:cover;"
                         onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'800\' height=\'420\' viewBox=\'0 0 800 420\'%3E%3Crect width=\'800\' height=\'420\' fill=\'%231a2b4a\'/%3E%3Crect x=\'340\' y=\'150\' width=\'120\' height=\'85\' rx=\'4\' fill=\'none\' stroke=\'%23c9a84c\' stroke-width=\'2\'/%3E%3Cpath d=\'M340 205 l25-30 l30 36 l18-18 l47 37\' fill=\'none\' stroke=\'%23c9a84c\' stroke-width=\'2\'/%3E%3Ccircle cx=\'370\' cy=\'172\' r=\'9\' fill=\'%23c9a84c\'/%3E%3Ctext x=\'400\' y=\'280\' text-anchor=\'middle\' fill=\'%23c9a84c\' font-size=\'14\' font-family=\'sans-serif\' opacity=\'0.7\'%3EKhông có ảnh%3C/text%3E%3C/svg%3E'">
                </a>
                @if($images->count() > 1)
                <div class="grid grid-cols-4 gap-2">
                    @foreach($images->slice(1)->take(4) as $image)
                        <a href="{{ $image->getUrl() }}"
                           class="glightbox overflow-hidden relative group"
                           style="border-radius:1px;"
                           data-gallery="product-gallery">
                            <img src="{{ $image->getUrl('thumb') }}" alt="{{ $product->title }}"
                                 class="w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                 style="height:80px; object-fit:cover;"
                                 onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'200\' height=\'80\' viewBox=\'0 0 200 80\'%3E%3Crect width=\'200\' height=\'80\' fill=\'%231a2b4a\'/%3E%3Crect x=\'80\' y=\'22\' width=\'40\' height=\'28\' rx=\'2\' fill=\'none\' stroke=\'%23c9a84c\' stroke-width=\'1.5\'/%3E%3Ccircle cx=\'90\' cy=\'31\' r=\'4\' fill=\'%23c9a84c\'/%3E%3Cpath d=\'M80 42 l10-10 l10 12 l7-7 l13 15\' fill=\'none\' stroke=\'%23c9a84c\' stroke-width=\'1.5\'/%3E%3C/svg%3E'">
                            <div class="absolute inset-0 bg-[#1a2b4a]/0 group-hover:bg-[#1a2b4a]/20 transition-colors duration-200"></div>
                        </a>
                    @endforeach
                </div>
                @endif
            </div>
            @else
            <div class="mb-8 bg-[#f8f7f4] flex items-center justify-center border border-gray-100" style="height:360px; border-radius:2px;">
                <div class="text-center text-gray-300">
                    <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24" class="mx-auto mb-2">
                        <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9l4-4 4 4 4-4 4 4M3 15l4 4 4-4 4 4"/>
                    </svg>
                    <p class="text-sm">Chưa có ảnh</p>
                </div>
            </div>
            @endif

            <!-- Info Table -->
            <div class="bg-white border border-gray-100 shadow-sm mb-6" style="border-radius:2px;">
                <div class="px-6 py-4 border-b border-gray-100">
                    <p class="section-label" style="font-size:0.65rem;">Chi tiết</p>
                    <h2 class="text-base font-bold text-[#1a2b4a] mt-0.5">Thông tin bất động sản</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-0 divide-y sm:divide-y-0">
                        <div class="flex justify-between items-center py-3 border-b border-gray-50 sm:pr-6 sm:border-r sm:border-b-0">
                            <span class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Giá thuê</span>
                            <span class="font-bold text-[#c9a84c] text-lg">{{ $product->formatted_price }}</span>
                        </div>
                        @if($product->area)
                        <div class="flex justify-between items-center py-3 border-b border-gray-50 sm:pl-6">
                            <span class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Diện tích</span>
                            <span class="font-semibold text-[#1a2b4a]">{{ $product->area }} m²</span>
                        </div>
                        @endif
                        @if($product->direction)
                        <div class="flex justify-between items-center py-3 border-b border-gray-50 sm:pr-6 sm:border-r">
                            <span class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Hướng nhà</span>
                            <span class="font-semibold text-[#1a2b4a]">{{ $product->direction }}</span>
                        </div>
                        @endif
                        @if($product->bedrooms !== null)
                        <div class="flex justify-between items-center py-3 border-b border-gray-50 sm:pl-6">
                            <span class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Phòng ngủ</span>
                            <span class="font-semibold text-[#1a2b4a]">{{ $product->bedrooms }} phòng</span>
                        </div>
                        @endif
                        @if($product->bathrooms !== null)
                        <div class="flex justify-between items-center py-3 border-b border-gray-50 sm:pr-6 sm:border-r">
                            <span class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Phòng WC</span>
                            <span class="font-semibold text-[#1a2b4a]">{{ $product->bathrooms }} phòng</span>
                        </div>
                        @endif
                        @if($product->category)
                        <div class="flex justify-between items-center py-3 border-b border-gray-50 sm:pl-6">
                            <span class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Danh mục</span>
                            <span class="font-semibold text-[#1a2b4a]">{{ $product->category->name }}</span>
                        </div>
                        @endif
                        @if($product->address)
                        <div class="flex justify-between items-center py-3 border-b border-gray-50 sm:pr-6 sm:border-r">
                            <span class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Địa chỉ</span>
                            <span class="font-semibold text-[#1a2b4a] text-right max-w-[60%]">{{ $product->address }}</span>
                        </div>
                        @endif
                        @if($product->province)
                        <div class="flex justify-between items-center py-3 sm:pl-6">
                            <span class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Tỉnh / TP</span>
                            <span class="font-semibold text-[#1a2b4a]">{{ $product->province->name }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Description -->
            @if($product->description)
            <div class="bg-white border border-gray-100 shadow-sm mb-6" style="border-radius:2px;">
                <div class="px-6 py-4 border-b border-gray-100">
                    <p class="section-label" style="font-size:0.65rem;">Thông tin</p>
                    <h2 class="text-base font-bold text-[#1a2b4a] mt-0.5">Mô tả chi tiết</h2>
                </div>
                <div class="p-6">
                    <div class="prose max-w-none text-gray-600 text-sm leading-relaxed prose-navy">
                        {!! $product->description !!}
                    </div>
                </div>
            </div>
            @endif

            <!-- Contact Form -->
            <div class="bg-white border border-gray-100 shadow-sm" style="border-radius:2px;">
                <div class="px-6 py-4 bg-[#1a2b4a]" style="border-radius:2px 2px 0 0;">
                    <p class="text-[#c9a84c] text-[0.65rem] uppercase tracking-[0.15em] font-semibold">Tư vấn miễn phí</p>
                    <h2 class="text-white font-bold text-base mt-0.5">Liên Hệ Tư Vấn</h2>
                </div>
                <div class="p-6">
                    <livewire:frontend.contact-form :productId="$product->id" />
                </div>
            </div>

        </div>

        <!-- Right Sidebar -->
        <div class="lg:w-72 shrink-0">

            <!-- Contact Card -->
            <div class="bg-[#1a2b4a] p-6 mb-5" style="border-radius:2px;">
                <p class="text-[#c9a84c] text-[0.65rem] uppercase tracking-[0.15em] font-semibold mb-1">Hotline hỗ trợ</p>
                <h3 class="text-white font-bold text-base mb-4">Liên hệ ngay</h3>
                @if(\App\Models\Setting::get('hotline'))
                    <a href="tel:{{ \App\Models\Setting::get('hotline') }}"
                       class="flex items-center gap-3 mb-4 group">
                        <div class="w-10 h-10 border border-[#c9a84c]/50 flex items-center justify-center shrink-0">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" class="text-[#c9a84c]">
                                <path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1-9.4 0-17-7.6-17-17 0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z"/>
                            </svg>
                        </div>
                        <span class="text-white font-bold text-xl group-hover:text-[#c9a84c] transition-colors">
                            {{ \App\Models\Setting::get('hotline') }}
                        </span>
                    </a>
                @endif
                @if(\App\Models\Setting::get('zalo_url'))
                    <a href="{{ \App\Models\Setting::get('zalo_url') }}" target="_blank"
                       class="block w-full text-center py-3 bg-[#c9a84c] text-white text-xs uppercase tracking-wider font-bold hover:bg-[#b8923e] transition-colors duration-200">
                        Chat Zalo ngay
                    </a>
                @endif
            </div>

            <!-- HOT Products Sidebar -->
            @if($hotProducts->isNotEmpty())
            <div class="bg-white border border-gray-100 shadow-sm" style="border-radius:2px;">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                    <span class="badge-hot">HOT</span>
                    <h3 class="text-[#1a2b4a] font-bold text-sm uppercase tracking-wider">BDS Nổi Bật</h3>
                </div>
                <div class="p-4 space-y-4">
                    @foreach($hotProducts as $hot)
                        <a href="{{ route('product.detail', $hot->slug) }}" class="flex gap-3 group">
                            <div class="w-16 h-14 shrink-0 overflow-hidden" style="border-radius:1px;">
                                <img src="{{ $hot->cover_image }}" alt="{{ $hot->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                     onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'64\' height=\'56\' viewBox=\'0 0 64 56\'%3E%3Crect width=\'64\' height=\'56\' fill=\'%231a2b4a\'/%3E%3Crect x=\'20\' y=\'14\' width=\'24\' height=\'18\' rx=\'2\' fill=\'none\' stroke=\'%23c9a84c\' stroke-width=\'1.5\'/%3E%3Ccircle cx=\'27\' cy=\'20\' r=\'3\' fill=\'%23c9a84c\'/%3E%3Cpath d=\'M20 28 l7-7 l7 8 l4-4 l8 10\' fill=\'none\' stroke=\'%23c9a84c\' stroke-width=\'1.5\'/%3E%3C/svg%3E'">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[0.8rem] font-semibold text-[#1a2b4a] line-clamp-2 group-hover:text-[#c9a84c] transition-colors leading-snug">
                                    {{ $hot->title }}
                                </p>
                                <p class="text-xs text-[#c9a84c] font-bold mt-1">{{ $hot->formatted_price }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
