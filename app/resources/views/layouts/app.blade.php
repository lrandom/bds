<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', \App\Models\Setting::get('seo_title', 'BDS Cho Thuê'))</title>
    <meta name="description" content="@yield('description', \App\Models\Setting::get('seo_description', 'Trang web bất động sản cho thuê hàng đầu'))">
    <meta name="keywords" content="@yield('keywords', \App\Models\Setting::get('seo_keywords', ''))">
    <meta property="og:site_name" content="{{ \App\Models\Setting::get('site_name', 'BDS Cho Thuê') }}">
    <meta property="og:type" content="website">
    @yield('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans text-[#2d3748]" style="background:#f8f7f4">

<!-- Header -->
<header class="sticky top-0 z-50 bg-[#1a2b4a] backdrop-blur-sm shadow-[0_2px_20px_rgba(26,43,74,0.25)]"
        x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-[68px]">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                @if(\App\Models\Setting::get('logo_path'))
                    <img src="{{ asset('storage/' . \App\Models\Setting::get('logo_path')) }}"
                         alt="{{ \App\Models\Setting::get('site_name', 'BDS Cho Thuê') }}"
                         class="h-9 w-auto object-contain">
                @else
                    <div class="w-9 h-9 border-2 border-[#c9a84c] flex items-center justify-center shrink-0">
                        <span class="text-[#c9a84c] font-bold text-lg leading-none">
                            {{ strtoupper(substr(\App\Models\Setting::get('site_name', 'B'), 0, 1)) }}
                        </span>
                    </div>
                @endif
                <span class="text-white font-bold text-lg tracking-wide">
                    {{ \App\Models\Setting::get('site_name', 'BDS Cho Thuê') }}
                </span>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-7">
                <a href="{{ route('home') }}"
                   class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Trang chủ</a>
                <a href="{{ route('listing') }}"
                   class="nav-link {{ request()->routeIs('listing') ? 'active' : '' }}">Cho thuê</a>
                <a href="{{ route('about') }}"
                   class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">Giới thiệu</a>
                <a href="{{ route('contact') }}"
                   class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Liên hệ</a>
            </nav>

            <!-- Auth Links -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="border border-white/30 text-white/80 text-xs uppercase tracking-wider font-semibold px-4 py-2 hover:border-[#c9a84c] hover:text-[#c9a84c] transition-all duration-200">
                            Đăng xuất
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="nav-link">Đăng nhập</a>
                    <a href="{{ route('register') }}"
                       class="btn-primary" style="padding: 0.5rem 1.25rem;">Đăng ký</a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <button @click="open = !open"
                    class="md:hidden p-2 text-white/80 hover:text-[#c9a84c] transition-colors">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden border-t border-white/10 py-4">
            <nav class="flex flex-col gap-1">
                <a href="{{ route('home') }}"
                   class="px-4 py-2.5 text-white/80 hover:text-[#c9a84c] hover:bg-white/5 text-sm uppercase tracking-wider font-semibold transition-colors">
                    Trang chủ
                </a>
                <a href="{{ route('listing') }}"
                   class="px-4 py-2.5 text-white/80 hover:text-[#c9a84c] hover:bg-white/5 text-sm uppercase tracking-wider font-semibold transition-colors">
                    Cho thuê
                </a>
                <a href="{{ route('about') }}"
                   class="px-4 py-2.5 text-white/80 hover:text-[#c9a84c] hover:bg-white/5 text-sm uppercase tracking-wider font-semibold transition-colors">
                    Giới thiệu
                </a>
                <a href="{{ route('contact') }}"
                   class="px-4 py-2.5 text-white/80 hover:text-[#c9a84c] hover:bg-white/5 text-sm uppercase tracking-wider font-semibold transition-colors">
                    Liên hệ
                </a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-4 py-2.5 text-white/80 hover:text-[#c9a84c] hover:bg-white/5 text-sm uppercase tracking-wider font-semibold transition-colors">
                            Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-left px-4 py-2.5 text-white/80 hover:text-[#c9a84c] hover:bg-white/5 text-sm uppercase tracking-wider font-semibold transition-colors">
                            Đăng xuất
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2.5 text-white/80 hover:text-[#c9a84c] hover:bg-white/5 text-sm uppercase tracking-wider font-semibold transition-colors">
                        Đăng nhập
                    </a>
                    <div class="px-4 pt-2">
                        <a href="{{ route('register') }}" class="btn-primary block text-center">Đăng ký</a>
                    </div>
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
<footer class="bg-[#1a2b4a] text-white/70 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

            <!-- Brand -->
            <div>
                <div class="flex items-center gap-3 mb-5">
                    @if(\App\Models\Setting::get('logo_path'))
                        <img src="{{ asset('storage/' . \App\Models\Setting::get('logo_path')) }}"
                             alt="{{ \App\Models\Setting::get('site_name', 'BDS Cho Thuê') }}"
                             class="h-9 w-auto object-contain">
                    @else
                        <div class="w-9 h-9 border-2 border-[#c9a84c] flex items-center justify-center">
                            <span class="text-[#c9a84c] font-bold text-lg leading-none">
                                {{ strtoupper(substr(\App\Models\Setting::get('site_name', 'B'), 0, 1)) }}
                            </span>
                        </div>
                    @endif
                    <span class="text-white font-bold text-lg tracking-wide">
                        {{ \App\Models\Setting::get('site_name', 'BDS Cho Thuê') }}
                    </span>
                </div>
                <p class="text-white/50 text-sm leading-relaxed">
                    Nền tảng bất động sản cho thuê cao cấp, kết nối người thuê và chủ nhà uy tín trên toàn quốc.
                </p>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-[#c9a84c] text-xs uppercase tracking-widest font-semibold mb-5">Thông tin liên hệ</h3>
                <ul class="space-y-3 text-sm text-white/55">
                    @if(\App\Models\Setting::get('hotline'))
                        <li class="flex items-center gap-3">
                            <span class="w-5 h-5 flex items-center justify-center text-[#c9a84c]">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1-9.4 0-17-7.6-17-17 0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z"/></svg>
                            </span>
                            <span>{{ \App\Models\Setting::get('hotline') }}</span>
                        </li>
                    @endif
                    @if(\App\Models\Setting::get('email'))
                        <li class="flex items-center gap-3">
                            <span class="w-5 h-5 flex items-center justify-center text-[#c9a84c]">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                            </span>
                            <span>{{ \App\Models\Setting::get('email') }}</span>
                        </li>
                    @endif
                    @if(\App\Models\Setting::get('address'))
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 flex items-center justify-center text-[#c9a84c] mt-0.5">
                                <svg width="12" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                            </span>
                            <span>{{ \App\Models\Setting::get('address') }}</span>
                        </li>
                    @endif
                    @if(\App\Models\Setting::get('working_hours'))
                        <li class="flex items-center gap-3">
                            <span class="w-5 h-5 flex items-center justify-center text-[#c9a84c]">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm.5 5v5.25l4.5 2.67-.75 1.23L11 13V7h1.5z"/></svg>
                            </span>
                            <span>{{ \App\Models\Setting::get('working_hours') }}</span>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- Social Links -->
            <div>
                <h3 class="text-[#c9a84c] text-xs uppercase tracking-widest font-semibold mb-5">Kết nối</h3>
                <div class="flex gap-3">
                    @if(\App\Models\Setting::get('facebook_url'))
                        <a href="{{ \App\Models\Setting::get('facebook_url') }}" target="_blank" rel="noopener"
                           class="w-10 h-10 border border-white/20 flex items-center justify-center text-white/60 hover:border-[#c9a84c] hover:text-[#c9a84c] transition-all duration-200"
                           title="Facebook">
                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    @endif
                    @if(\App\Models\Setting::get('zalo_url'))
                        <a href="{{ \App\Models\Setting::get('zalo_url') }}" target="_blank" rel="noopener"
                           class="w-10 h-10 border border-white/20 flex items-center justify-center text-white/60 hover:border-[#c9a84c] hover:text-[#c9a84c] transition-all duration-200"
                           title="Zalo">
                            <span class="text-xs font-bold">Zalo</span>
                        </a>
                    @endif
                </div>
                <div class="mt-6 pt-4 border-t border-white/10">
                    <a href="{{ route('listing') }}" class="btn-primary text-center block" style="padding: 0.6rem 1rem;">
                        Xem bất động sản
                    </a>
                </div>
            </div>
        </div>

        <div class="border-t footer-divider mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-white/35">
            <p>&copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'BDS Cho Thuê') }}. Tất cả quyền được bảo lưu.</p>
            <p>Thiết kế bởi <a href="https://web.facebook.com/vo.danh.7739/" target="_blank" rel="noopener" class="text-[#c9a84c] hover:underline">V-Matrix</a></p>
        </div>
    </div>
</footer>

<!-- Sticky Chat Buttons -->
<div class="fixed bottom-6 right-6 z-50 flex flex-col gap-3">
    @if(\App\Models\Setting::get('zalo_url'))
        <a href="{{ \App\Models\Setting::get('zalo_url') }}" target="_blank" rel="noopener"
           class="chat-btn-zalo rounded-full flex items-center justify-center transition-all duration-200"
           style="width:52px;height:52px;"
           title="Chat Zalo">
            <span class="text-white text-xs font-bold leading-tight text-center">Zalo</span>
        </a>
    @endif
    @if(\App\Models\Setting::get('facebook_url'))
        <a href="{{ \App\Models\Setting::get('facebook_url') }}" target="_blank" rel="noopener"
           class="chat-btn-fb rounded-full flex items-center justify-center transition-all duration-200"
           style="width:52px;height:52px;"
           title="Facebook">
            <svg width="22" height="22" fill="white" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
        </a>
    @endif
</div>

@livewireScripts
</body>
</html>
