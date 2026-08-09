@extends('layouts.app')

@section('title', '404 - Trang không tồn tại')

@section('content')
<div class="min-h-[calc(100vh-200px)] flex items-center justify-center px-4 py-12">
    <div class="text-center">
        <div class="text-9xl font-bold text-blue-100 mb-4">404</div>
        <h1 class="text-3xl font-bold text-gray-800 mb-3">Trang không tồn tại</h1>
        <p class="text-gray-500 mb-8 max-w-md mx-auto">
            Trang bạn đang tìm kiếm không tồn tại hoặc đã bị xóa. Vui lòng kiểm tra lại đường dẫn.
        </p>
        <a href="{{ route('home') }}"
           class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-medium transition">
            Về trang chủ
        </a>
    </div>
</div>
@endsection
