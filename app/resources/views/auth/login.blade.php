@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="min-h-[calc(100vh-68px)] flex">

    <!-- Left Panel — Navy Brand -->
    <div class="hidden lg:flex lg:w-1/2 bg-[#1a2b4a] flex-col items-center justify-center p-12 relative overflow-hidden">
        <!-- Subtle pattern overlay -->
        <div class="absolute inset-0 opacity-5"
             style="background-image:repeating-linear-gradient(45deg, #c9a84c 0, #c9a84c 1px, transparent 0, transparent 50%); background-size:20px 20px;"></div>
        <!-- Gold accent circle -->
        <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full"
             style="background:radial-gradient(circle, rgba(201,168,76,0.12) 0%, transparent 70%);"></div>
        <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full"
             style="background:radial-gradient(circle, rgba(201,168,76,0.08) 0%, transparent 70%);"></div>

        <div class="relative z-10 text-center max-w-sm">
            <!-- Logo -->
            <div class="flex items-center justify-center gap-3 mb-10">
                <div class="w-12 h-12 border-2 border-[#c9a84c] flex items-center justify-center">
                    <span class="text-[#c9a84c] font-bold text-2xl leading-none">B</span>
                </div>
                <span class="text-white font-bold text-2xl tracking-wide">
                    BDS <span class="text-[#c9a84c]">Cho Thuê</span>
                </span>
            </div>

            <div class="w-10 h-px bg-[#c9a84c] mx-auto mb-8"></div>

            <h2 class="text-white text-2xl font-bold mb-3 leading-tight">
                Bất động sản cao cấp<br>tại đầu ngón tay bạn
            </h2>
            <p class="text-white/50 text-sm leading-relaxed">
                Khám phá hàng nghìn bất động sản cho thuê chất lượng cao trên toàn quốc với đội ngũ tư vấn chuyên nghiệp.
            </p>

            <div class="mt-10 grid grid-cols-3 gap-4 text-center">
                <div>
                    <p class="text-[#c9a84c] font-bold text-xl">1,200+</p>
                    <p class="text-white/40 text-xs uppercase tracking-wider mt-1">BDS</p>
                </div>
                <div class="border-x border-white/10">
                    <p class="text-[#c9a84c] font-bold text-xl">63</p>
                    <p class="text-white/40 text-xs uppercase tracking-wider mt-1">Tỉnh thành</p>
                </div>
                <div>
                    <p class="text-[#c9a84c] font-bold text-xl">5K+</p>
                    <p class="text-white/40 text-xs uppercase tracking-wider mt-1">Khách hàng</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel — Form -->
    <div class="flex-1 flex items-center justify-center px-6 py-12 bg-[#f8f7f4]">
        <div class="w-full max-w-md">

            <!-- Mobile logo -->
            <div class="flex items-center justify-center gap-3 mb-8 lg:hidden">
                <div class="w-10 h-10 border-2 border-[#c9a84c] flex items-center justify-center">
                    <span class="text-[#c9a84c] font-bold text-lg leading-none">B</span>
                </div>
                <span class="text-[#1a2b4a] font-bold text-xl tracking-wide">BDS Cho Thuê</span>
            </div>

            <div class="mb-8">
                <p class="section-label mb-1">Chào mừng trở lại</p>
                <h1 class="text-2xl font-bold text-[#1a2b4a]">Đăng nhập</h1>
            </div>

            @if($errors->any())
                <div class="border border-red-200 bg-red-50 p-4 mb-6">
                    @foreach($errors->all() as $error)
                        <p class="text-red-600 text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if(session('error'))
                <div class="border border-red-200 bg-red-50 p-4 mb-6">
                    <p class="text-red-600 text-sm">{{ session('error') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="filter-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           required autofocus autocomplete="email"
                           class="input-gold"
                           placeholder="email@example.com">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="filter-label">Mật khẩu</label>
                    <input type="password" id="password" name="password"
                           required autocomplete="current-password"
                           class="input-gold"
                           placeholder="••••••••">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember"
                               class="border-gray-300 text-[#c9a84c] focus:ring-[#c9a84c]">
                        <span class="text-sm text-gray-500">Ghi nhớ đăng nhập</span>
                    </label>
                </div>

                <button type="submit"
                        class="btn-primary w-full text-center justify-center"
                        style="padding:0.875rem 1.5rem; display:block;">
                    Đăng nhập
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                <p class="text-sm text-gray-400">
                    Chưa có tài khoản?
                    <a href="{{ route('register') }}"
                       class="text-[#1a2b4a] font-semibold hover:text-[#c9a84c] transition-colors">
                        Đăng ký ngay
                    </a>
                </p>
            </div>

        </div>
    </div>

</div>
@endsection
