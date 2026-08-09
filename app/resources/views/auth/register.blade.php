@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<div class="min-h-[calc(100vh-200px)] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-white text-2xl font-bold">B</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Đăng ký tài khoản</h1>
                <p class="text-gray-500 text-sm mt-1">Tạo tài khoản để sử dụng đầy đủ tính năng</p>
            </div>

            <livewire:frontend.register-form />

            <p class="text-center text-sm text-gray-500 mt-6">
                Đã có tài khoản?
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium">Đăng nhập</a>
            </p>
        </div>
    </div>
</div>
@endsection
