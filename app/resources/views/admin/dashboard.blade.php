@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $totalProducts = \App\Models\Product::count();
    $totalUsers = \App\Models\User::count();
    $unreadContacts = \App\Models\Contact::where('is_read', false)->count();
    $pendingUsers = \App\Models\User::where('status', 'pending')->count();
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <!-- Total Products -->
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-2xl">🏠</span>
            <span class="text-sm text-gray-400">Sản phẩm</span>
        </div>
        <div class="text-3xl font-bold text-gray-800">{{ number_format($totalProducts) }}</div>
        <p class="text-sm text-gray-500 mt-1">Tổng sản phẩm</p>
    </div>

    <!-- Total Users -->
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-2xl">👥</span>
            <span class="text-sm text-gray-400">Người dùng</span>
        </div>
        <div class="text-3xl font-bold text-gray-800">{{ number_format($totalUsers) }}</div>
        <p class="text-sm text-gray-500 mt-1">Tổng người dùng</p>
    </div>

    <!-- Unread Contacts -->
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-2xl">📩</span>
            @if($unreadContacts > 0)
                <span class="text-xs bg-red-500 text-white px-2 py-0.5 rounded-full font-medium">{{ $unreadContacts }}</span>
            @endif
        </div>
        <div class="text-3xl font-bold text-gray-800">{{ number_format($unreadContacts) }}</div>
        <p class="text-sm text-gray-500 mt-1">Liên hệ chưa đọc</p>
    </div>

    <!-- Pending Users -->
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-2xl">⏳</span>
            @if($pendingUsers > 0)
                <span class="text-xs bg-yellow-500 text-white px-2 py-0.5 rounded-full font-medium">{{ $pendingUsers }}</span>
            @endif
        </div>
        <div class="text-3xl font-bold text-gray-800">{{ number_format($pendingUsers) }}</div>
        <p class="text-sm text-gray-500 mt-1">Chờ duyệt</p>
    </div>
</div>

<!-- Quick Links -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Thao tác nhanh</h3>
        <div class="space-y-2">
            <a href="{{ route('admin.products.create') }}"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 text-gray-700 hover:text-blue-600 transition">
                <span>➕</span>
                <span class="font-medium">Thêm sản phẩm mới</span>
            </a>
            <a href="{{ route('admin.contacts.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 text-gray-700 hover:text-blue-600 transition">
                <span>📩</span>
                <span class="font-medium">Xem liên hệ mới</span>
                @if($unreadContacts > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $unreadContacts }}</span>
                @endif
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 text-gray-700 hover:text-blue-600 transition">
                <span>👤</span>
                <span class="font-medium">Duyệt tài khoản</span>
                @if($pendingUsers > 0)
                    <span class="ml-auto bg-yellow-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $pendingUsers }}</span>
                @endif
            </a>
            <a href="{{ route('admin.settings.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 text-gray-700 hover:text-blue-600 transition">
                <span>⚙️</span>
                <span class="font-medium">Cài đặt hệ thống</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Thông tin hệ thống</h3>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Laravel version</span>
                <span class="font-medium">{{ app()->version() }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">PHP version</span>
                <span class="font-medium">{{ PHP_VERSION }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Environment</span>
                <span class="font-medium {{ app()->isProduction() ? 'text-green-600' : 'text-yellow-600' }}">
                    {{ app()->environment() }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Trang web</span>
                <a href="{{ route('home') }}" target="_blank" class="text-blue-600 hover:underline font-medium">Xem trang chủ</a>
            </div>
        </div>
    </div>
</div>
@endsection
