<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BDS Cho Thuê')</title>
    <meta name="description" content="@yield('description', 'Trang web bất động sản cho thuê hàng đầu')">
    @yield('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 font-sans text-gray-800">

<!-- Header -->
<header class="sticky top-0 z-50 bg-white shadow" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-lg">B</span>
                </div>
                <span class="text-xl font-bold text-blue-600">BDS Cho Thuê</span>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600 font-medium transition {{ request()->routeIs('home') ? 'text-blue-600' : '' }}">Trang chủ</a>
                <a href="{{ route('listing') }}" class="text-gray-600 hover:text-blue-600 font-medium transition {{ request()->routeIs('listing') ? 'text-blue-600' : '' }}">Cho thuê</a>
                <a href="{{ route('about') }}" class="text-gray-600 hover:text-blue-600 font-medium transition {{ request()->routeIs('about') ? 'text-blue-600' : '' }}">Giới thiệu</a>
                <a href="{{ route('contact') }}" class="text-gray-600 hover:text-blue-600 font-medium transition {{ request()->routeIs('contact') ? 'text-blue-600' : '' }}">Liên hệ</a>
            </nav>

            <!-- Auth Links -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 font-medium transition">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium transition">Đăng ký</a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <button @click="open = !open" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" x-transition class="md:hidden py-3 border-t border-gray-100">
            <nav class="flex flex-col gap-2">
                <a href="{{ route('home') }}" class="px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium">Trang chủ</a>
                <a href="{{ route('listing') }}" class="px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium">Cho thuê</a>
                <a href="{{ route('about') }}" class="px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium">Giới thiệu</a>
                <a href="{{ route('contact') }}" class="px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium">Liên hệ</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="px-3 py-2 text-blue-600 font-medium">Đăng ký</a>
                @endauth
            </nav>
        </div>
    </div>
</header>

<!-- Main Content -->
<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-gray-800 text-gray-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- About -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold">B</span>
                    </div>
                    <span class="text-white font-bold text-lg">BDS Cho Thuê</span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Nền tảng bất động sản cho thuê uy tín, kết nối hàng nghìn người thuê và chủ nhà trên toàn quốc.
                </p>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-white font-semibold mb-4">Thông tin liên hệ</h3>
                <ul class="space-y-2 text-sm text-gray-400">
                    @if(\App\Models\Setting::get('hotline'))
                        <li class="flex items-center gap-2">
                            <span>📞</span>
                            <span>{{ \App\Models\Setting::get('hotline') }}</span>
                        </li>
                    @endif
                    @if(\App\Models\Setting::get('email'))
                        <li class="flex items-center gap-2">
                            <span>✉️</span>
                            <span>{{ \App\Models\Setting::get('email') }}</span>
                        </li>
                    @endif
                    @if(\App\Models\Setting::get('address'))
                        <li class="flex items-center gap-2">
                            <span>📍</span>
                            <span>{{ \App\Models\Setting::get('address') }}</span>
                        </li>
                    @endif
                    @if(\App\Models\Setting::get('working_hours'))
                        <li class="flex items-center gap-2">
                            <span>🕐</span>
                            <span>{{ \App\Models\Setting::get('working_hours') }}</span>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- Social Links -->
            <div>
                <h3 class="text-white font-semibold mb-4">Mạng xã hội</h3>
                <div class="flex gap-3">
                    @if(\App\Models\Setting::get('facebook_url'))
                        <a href="{{ \App\Models\Setting::get('facebook_url') }}" target="_blank" rel="noopener"
                           class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-500 transition">
                            <span class="text-white text-sm font-bold">f</span>
                        </a>
                    @endif
                    @if(\App\Models\Setting::get('zalo_url'))
                        <a href="{{ \App\Models\Setting::get('zalo_url') }}" target="_blank" rel="noopener"
                           class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center hover:bg-blue-400 transition">
                            <span class="text-white text-xs font-bold">Zalo</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} BDS Cho Thuê. Tất cả quyền được bảo lưu.</p>
        </div>
    </div>
</footer>

<!-- Sticky Chat Buttons -->
<div class="fixed bottom-6 right-6 z-50 flex flex-col gap-3">
    @if(\App\Models\Setting::get('zalo_url'))
        <a href="{{ \App\Models\Setting::get('zalo_url') }}" target="_blank" rel="noopener"
           class="w-14 h-14 bg-blue-500 rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform"
           title="Zalo">
            <span class="text-white text-xs font-bold leading-tight text-center">Zalo</span>
        </a>
    @endif
    @if(\App\Models\Setting::get('fb_page_id'))
        <a href="https://m.me/{{ \App\Models\Setting::get('fb_page_id') }}" target="_blank" rel="noopener"
           class="w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform"
           title="Messenger">
            <span class="text-white text-lg font-bold">M</span>
        </a>
    @endif
</div>

@livewireScripts
</body>
</html>
