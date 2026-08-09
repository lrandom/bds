@extends('layouts.app')

@section('title', 'BDS Cho Thuê')

@section('content')
@php
    $listingBanner = \App\Models\Banner::active()->where('position', 'listing')->first();
@endphp

<!-- Banner Top -->
@if($listingBanner)
<div class="relative w-full h-48 md:h-64 overflow-hidden bg-gray-800">
    <img src="{{ asset('storage/' . $listingBanner->image_path) }}"
         alt="{{ $listingBanner->title }}"
         class="w-full h-full object-cover opacity-70">
    <div class="absolute inset-0 flex items-center justify-center">
        <h1 class="text-white text-3xl md:text-4xl font-bold text-center drop-shadow-lg">
            {{ $listingBanner->title ?: 'BDS Cho Thuê' }}
        </h1>
    </div>
</div>
@else
<div class="bg-blue-600 py-10 px-4 text-center">
    <h1 class="text-white text-3xl font-bold">BDS Cho Thuê</h1>
    <p class="text-blue-100 mt-2">Tìm kiếm bất động sản phù hợp với bạn</p>
</div>
@endif

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <livewire:frontend.product-filter />
</div>
@endsection
