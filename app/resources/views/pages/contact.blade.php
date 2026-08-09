@extends('layouts.app')

@section('title', 'Liên hệ')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Liên hệ</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Contact Info -->
        <div>
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Thông tin liên hệ</h2>
            <div class="space-y-5">
                @if(\App\Models\Setting::get('hotline'))
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-xl">📞</span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Hotline</p>
                        <a href="tel:{{ \App\Models\Setting::get('hotline') }}" class="text-lg font-semibold text-blue-600 hover:text-blue-700">
                            {{ \App\Models\Setting::get('hotline') }}
                        </a>
                    </div>
                </div>
                @endif

                @if(\App\Models\Setting::get('email'))
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-xl">✉️</span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Email</p>
                        <a href="mailto:{{ \App\Models\Setting::get('email') }}" class="text-lg font-semibold text-gray-700 hover:text-blue-600">
                            {{ \App\Models\Setting::get('email') }}
                        </a>
                    </div>
                </div>
                @endif

                @if(\App\Models\Setting::get('address'))
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-xl">📍</span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Địa chỉ</p>
                        <p class="text-gray-700 font-medium">{{ \App\Models\Setting::get('address') }}</p>
                    </div>
                </div>
                @endif

                @if(\App\Models\Setting::get('working_hours'))
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-xl">🕐</span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Giờ làm việc</p>
                        <p class="text-gray-700 font-medium">{{ \App\Models\Setting::get('working_hours') }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Contact Form -->
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Gửi tin nhắn</h2>
            <livewire:frontend.contact-form />
        </div>
    </div>
</div>
@endsection
