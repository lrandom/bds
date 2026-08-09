@extends('layouts.app')

@section('title', 'BDS Cho Thuê')

@section('content')
@php
    $listingBanner = \App\Models\Banner::active()->where('position', 'listing')->first();
@endphp

<!-- Hero Banner -->
<div class="relative w-full overflow-hidden bg-[#1a2b4a]" style="height:280px;">
    @if($listingBanner)
        <img src="{{ asset('storage/' . $listingBanner->image_path) }}"
             alt="{{ $listingBanner->title }}"
             class="w-full h-full object-cover opacity-40">
    @else
        <div class="absolute inset-0 bg-linear-to-br from-[#1a2b4a] via-[#243763] to-[#0f1d33]"></div>
        <div class="absolute inset-0" style="background-image:radial-gradient(circle at 20% 50%, rgba(201,168,76,0.08) 0%, transparent 60%)"></div>
    @endif
    <div class="absolute inset-0 hero-overlay"></div>
    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
        <p class="section-label mb-2">Danh sách</p>
        <h1 class="text-3xl md:text-4xl font-bold text-white drop-shadow-lg">
            {{ $listingBanner->title ?? 'BDS Cho Thuê' }}
        </h1>
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-white/50 text-xs mt-4 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-[#c9a84c] transition-colors">Trang chủ</a>
            <span>/</span>
            <span class="text-[#c9a84c]">Cho thuê</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <livewire:frontend.product-filter />
</div>
@endsection
