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
    <nav class="text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-blue-600">Trang chủ</a>
        <span class="mx-2">/</span>
        <a href="{{ route('listing') }}" class="hover:text-blue-600">Cho thuê</a>
        <span class="mx-2">/</span>
        <span class="text-gray-700">{{ $product->title }}</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Left Column -->
        <div class="flex-1 min-w-0">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6">{{ $product->title }}</h1>

            <!-- Gallery -->
            @if($images->isNotEmpty())
            <div class="mb-6">
                <!-- Main Image -->
                <a href="{{ $images->first()->getUrl() }}" class="glightbox block mb-3 rounded-xl overflow-hidden"
                   data-gallery="product-gallery">
                    <img src="{{ $product->cover_image }}" alt="{{ $product->title }}"
                         class="w-full h-72 md:h-96 object-cover">
                </a>
                <!-- Thumbnails -->
                @if($images->count() > 1)
                <div class="grid grid-cols-4 gap-2">
                    @foreach($images->slice(1) as $image)
                        <a href="{{ $image->getUrl() }}" class="glightbox rounded-lg overflow-hidden"
                           data-gallery="product-gallery">
                            <img src="{{ $image->getUrl('thumb') }}" alt="{{ $product->title }}"
                                 class="w-full h-20 object-cover hover:opacity-80 transition">
                        </a>
                    @endforeach
                </div>
                @endif
            </div>
            @else
            <div class="mb-6 rounded-xl overflow-hidden bg-gray-200 h-72 flex items-center justify-center">
                <span class="text-gray-400">Chưa có ảnh</span>
            </div>
            @endif

            <!-- Info Table -->
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Thông tin bất động sản</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">Giá thuê</span>
                        <span class="font-semibold text-blue-600">{{ $product->formatted_price }}</span>
                    </div>
                    @if($product->area)
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">Diện tích</span>
                        <span class="font-medium">{{ $product->area }} m²</span>
                    </div>
                    @endif
                    @if($product->direction)
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">Hướng nhà</span>
                        <span class="font-medium">{{ $product->direction }}</span>
                    </div>
                    @endif
                    @if($product->bedrooms !== null)
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">Phòng ngủ</span>
                        <span class="font-medium">{{ $product->bedrooms }} phòng</span>
                    </div>
                    @endif
                    @if($product->bathrooms !== null)
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">WC</span>
                        <span class="font-medium">{{ $product->bathrooms }} phòng</span>
                    </div>
                    @endif
                    @if($product->category)
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">Danh mục</span>
                        <span class="font-medium">{{ $product->category->name }}</span>
                    </div>
                    @endif
                    @if($product->address)
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">Địa chỉ</span>
                        <span class="font-medium text-right">{{ $product->address }}</span>
                    </div>
                    @endif
                    @if($product->province)
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-sm">Tỉnh/TP</span>
                        <span class="font-medium">{{ $product->province->name }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Description -->
            @if($product->description)
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Mô tả chi tiết</h2>
                <div class="prose max-w-none text-gray-700">
                    {!! $product->description !!}
                </div>
            </div>
            @endif

            <!-- Contact Form -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Liên hệ tư vấn</h2>
                <livewire:frontend.contact-form :productId="$product->id" />
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="lg:w-72 flex-shrink-0">
            <!-- Contact Card -->
            <div class="bg-blue-600 rounded-xl p-6 text-white mb-6">
                <h3 class="font-semibold text-lg mb-3">Liên hệ ngay</h3>
                @if(\App\Models\Setting::get('hotline'))
                    <a href="tel:{{ \App\Models\Setting::get('hotline') }}"
                       class="flex items-center gap-2 text-white hover:text-blue-100 transition mb-2">
                        <span>📞</span>
                        <span class="font-bold text-xl">{{ \App\Models\Setting::get('hotline') }}</span>
                    </a>
                @endif
                @if(\App\Models\Setting::get('zalo_url'))
                    <a href="{{ \App\Models\Setting::get('zalo_url') }}" target="_blank"
                       class="block w-full mt-3 bg-white text-blue-600 text-center py-2 rounded-lg font-medium hover:bg-blue-50 transition">
                        Chat Zalo
                    </a>
                @endif
            </div>

            <!-- HOT Products Sidebar -->
            @if($hotProducts->isNotEmpty())
            <div class="bg-white rounded-xl shadow p-4">
                <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    BDS HOT
                    <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded">HOT</span>
                </h3>
                <div class="space-y-3">
                    @foreach($hotProducts as $hot)
                        <a href="{{ route('product.detail', $hot->slug) }}" class="flex gap-3 group">
                            <img src="{{ $hot->cover_image }}" alt="{{ $hot->title }}"
                                 class="w-16 h-14 object-cover rounded-lg flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-700 line-clamp-2 group-hover:text-blue-600">{{ $hot->title }}</p>
                                <p class="text-xs text-blue-600 font-bold mt-1">{{ $hot->formatted_price }}</p>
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
