@extends('layouts.app')

@section('title', 'Giới thiệu')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Giới thiệu</h1>
    <div class="prose max-w-none">
        {!! \App\Models\Setting::get('intro_content', '<p>Chào mừng đến với BDS Cho Thuê - nền tảng kết nối người thuê và chủ nhà hàng đầu tại Việt Nam.</p>') !!}
    </div>
</div>
@endsection
