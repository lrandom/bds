@extends('layouts.app')

@section('title', 'Đăng ký tài khoản')

@section('content')
<div class="min-h-[calc(100vh-68px)] flex">

    <!-- Left Panel — Navy Brand -->
    <div class="hidden lg:flex lg:w-1/2 bg-[#1a2b4a] flex-col items-center justify-center p-12 relative overflow-hidden">
        <!-- Subtle pattern overlay -->
        <div class="absolute inset-0 opacity-5"
             style="background-image:repeating-linear-gradient(45deg, #c9a84c 0, #c9a84c 1px, transparent 0, transparent 50%); background-size:20px 20px;"></div>
        <!-- Gold accent circles -->
        <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full"
             style="background:radial-gradient(circle, rgba(201,168,76,0.12) 0%, transparent 70%);"></div>
        <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full"
             style="background:radial-gradient(circle, rgba(201,168,76,0.08) 0%, transparent 70%);"></div>

        <div class="relative z-10 text-center max-w-sm">
            <!-- Logo -->
            <div class="flex items-center justify-center gap-3 mb-10">
                @php $logoPath = \App\Models\Setting::get('logo_path'); @endphp
                @if($logoPath)
                    <img src="{{ asset('storage/' . $logoPath) }}" alt="Logo" class="h-12 object-contain">
                @else
                    <div class="w-12 h-12 border-2 border-[#c9a84c] flex items-center justify-center">
                        <span class="text-[#c9a84c] font-bold text-2xl leading-none">
                            {{ strtoupper(substr(\App\Models\Setting::get('site_name', 'B'), 0, 1)) }}
                        </span>
                    </div>
                    <span class="text-white font-bold text-2xl tracking-wide">
                        {{ \App\Models\Setting::get('site_name', 'BDS Cho Thuê') }}
                    </span>
                @endif
            </div>

            <div class="w-10 h-px bg-[#c9a84c] mx-auto mb-8"></div>

            <h2 class="text-white text-2xl font-bold mb-3 leading-tight">
                Tham gia cùng<br>hàng nghìn khách hàng
            </h2>
            <p class="text-white/50 text-sm leading-relaxed">
                Đăng ký để khám phá hàng nghìn bất động sản cho thuê chất lượng cao và nhận tư vấn từ đội ngũ chuyên nghiệp.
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
                @if($logoPath ?? \App\Models\Setting::get('logo_path'))
                    <img src="{{ asset('storage/' . \App\Models\Setting::get('logo_path')) }}" alt="Logo" class="h-10 object-contain">
                @else
                    <div class="w-10 h-10 border-2 border-[#c9a84c] flex items-center justify-center">
                        <span class="text-[#c9a84c] font-bold text-lg leading-none">
                            {{ strtoupper(substr(\App\Models\Setting::get('site_name', 'B'), 0, 1)) }}
                        </span>
                    </div>
                    <span class="text-[#1a2b4a] font-bold text-xl tracking-wide">
                        {{ \App\Models\Setting::get('site_name', 'BDS Cho Thuê') }}
                    </span>
                @endif
            </div>

            <div class="mb-8">
                <p class="section-label mb-1">Tạo tài khoản mới</p>
                <h1 class="text-2xl font-bold text-[#1a2b4a]">Đăng ký</h1>
            </div>

            <livewire:frontend.register-form />

            <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                <p class="text-sm text-gray-400">
                    Đã có tài khoản?
                    <a href="{{ route('login') }}"
                       class="text-[#1a2b4a] font-semibold hover:text-[#c9a84c] transition-colors">
                        Đăng nhập
                    </a>
                </p>
            </div>

        </div>
    </div>

</div>
@endsection
