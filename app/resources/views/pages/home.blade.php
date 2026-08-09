@extends('layouts.app')

@section('title', 'BDS Cho Thuê - Trang chủ')

@section('content')
@php
    $homeBanners = \App\Models\Banner::active()->where('position', 'home')->get();
    $hotProducts = \App\Models\Product::active()->hot()->with(['media', 'category', 'province'])->limit(6)->get();
    $latestProducts = \App\Models\Product::active()->latest()->with(['media', 'category', 'province'])->limit(6)->get();
@endphp

<!-- Banner Slider -->
@if($homeBanners->isNotEmpty())
<section class="relative w-full overflow-hidden bg-gray-900"
         x-data="{
             current: 0,
             total: {{ $homeBanners->count() }},
             init() {
                 setInterval(() => {
                     this.current = (this.current + 1) % this.total;
                 }, 4000);
             }
         }">
    <div class="relative h-80 md:h-[500px]">
        @foreach($homeBanners as $index => $banner)
            <div class="absolute inset-0 transition-opacity duration-700"
                 :class="current === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 z-0'">
                @if($banner->link)
                    <a href="{{ $banner->link }}" class="block w-full h-full">
                @endif
                    <img src="{{ asset('storage/' . $banner->image_path) }}"
                         alt="{{ $banner->title }}"
                         class="w-full h-full object-cover">
                    @if($banner->title)
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                            <h2 class="text-white text-2xl md:text-4xl font-bold text-center px-4 drop-shadow-lg">{{ $banner->title }}</h2>
                        </div>
                    @endif
                @if($banner->link)
                    </a>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Dots Navigation -->
    @if($homeBanners->count() > 1)
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-20">
            @foreach($homeBanners as $index => $banner)
                <button @click="current = {{ $index }}"
                        :class="current === {{ $index }} ? 'bg-white' : 'bg-white/50'"
                        class="w-2.5 h-2.5 rounded-full transition-all duration-300"></button>
            @endforeach
        </div>
    @endif
</section>
@endif

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <!-- BDS HOT Section -->
    @if($hotProducts->isNotEmpty())
    <section class="mb-14">
        <div class="flex items-center gap-3 mb-6">
            <h2 class="text-2xl font-bold text-gray-800">BDS HOT</h2>
            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded font-semibold">HOT</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($hotProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <div class="mt-6 text-center">
            <a href="{{ route('listing') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium transition">
                Xem tất cả BDS Hot
            </a>
        </div>
    </section>
    @endif

    <!-- Latest Products Section -->
    @if($latestProducts->isNotEmpty())
    <section>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">BDS Cho Thuê Mới Nhất</h2>
            <a href="{{ route('listing') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">Xem tất cả →</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latestProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>
    @endif

</div>
@endsection
