<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - BDS Cho Thuê</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: true }">
    <!-- Sidebar -->
    <aside class="bg-gray-900 text-white w-64 flex-shrink-0 flex flex-col transition-all duration-300" :class="sidebarOpen ? 'w-64' : 'w-16'">
        <!-- Logo -->
        <div class="h-16 flex items-center px-6 border-b border-gray-700">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center flex-shrink-0">
                    <span class="text-white font-bold">B</span>
                </div>
                <span class="text-white font-bold text-lg" x-show="sidebarOpen">BDS Admin</span>
            </a>
        </div>

        <!-- Nav Items -->
        <nav class="flex-1 py-4 overflow-y-auto">
            @php
                $navItems = [
                    ['route' => 'admin.dashboard', 'icon' => '📊', 'label' => 'Dashboard'],
                    ['route' => 'admin.products.index', 'icon' => '🏠', 'label' => 'Sản phẩm'],
                    ['route' => 'admin.categories.index', 'icon' => '📁', 'label' => 'Danh mục'],
                    ['route' => 'admin.banners.index', 'icon' => '🖼️', 'label' => 'Banner'],
                    ['route' => 'admin.users.index', 'icon' => '👥', 'label' => 'Người dùng'],
                    ['route' => 'admin.contacts.index', 'icon' => '📩', 'label' => 'Liên hệ'],
                    ['route' => 'admin.settings.index', 'icon' => '⚙️', 'label' => 'Cài đặt'],
                ];
            @endphp
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-6 py-3 text-gray-300 hover:text-white hover:bg-gray-700 transition {{ request()->routeIs($item['route']) ? 'bg-gray-700 text-white border-r-2 border-blue-400' : '' }}">
                    <span class="text-xl flex-shrink-0">{{ $item['icon'] }}</span>
                    <span x-show="sidebarOpen">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <!-- Logout -->
        <div class="border-t border-gray-700 p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full text-gray-400 hover:text-white transition px-2 py-2 rounded-lg hover:bg-gray-700">
                    <span class="text-xl flex-shrink-0">🚪</span>
                    <span x-show="sidebarOpen">Đăng xuất</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Bar -->
        <header class="bg-white shadow h-16 flex items-center justify-between px-6">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg font-semibold text-gray-700">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500">Xin chào,</span>
                <span class="text-sm font-medium text-gray-700">{{ auth()->user()?->name ?? 'Admin' }}</span>
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                    <span class="text-white text-sm font-bold">{{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}</span>
                </div>
            </div>
        </header>

        <!-- Flash Toast -->
        @if(session('success') || session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                 x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white font-medium
                    {{ session('success') ? 'bg-green-500' : 'bg-red-500' }}">
                {{ session('success') ?? session('error') }}
            </div>
        @endif

        <!-- Content -->
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
@livewireScripts
</body>
</html>
