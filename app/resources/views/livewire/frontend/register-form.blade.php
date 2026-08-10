<div>
    @if($submitted)
        <div class="border border-green-200 bg-green-50 p-6 text-center">
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="text-[#1a2b4a] font-semibold text-xl mb-2">Đăng ký thành công!</h3>
            <p class="text-gray-500 text-sm leading-relaxed">
                Tài khoản của bạn đang chờ admin xét duyệt.<br>
                Chúng tôi sẽ thông báo qua email khi tài khoản được kích hoạt.
            </p>
        </div>
    @else
        <form class="space-y-5">
            <!-- Name -->
            <div>
                <label class="filter-label">
                    Họ tên <span class="text-red-500">*</span>
                </label>
                <input type="text" wire:model="name"
                       class="input-gold"
                       placeholder="Nguyễn Văn A">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="filter-label">
                    Email <span class="text-red-500">*</span>
                </label>
                <input type="email" wire:model.live="email"
                       class="input-gold"
                       placeholder="email@example.com">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="filter-label">
                    Mật khẩu <span class="text-red-500">*</span>
                </label>
                <input type="password" wire:model="password"
                       class="input-gold"
                       placeholder="Tối thiểu 8 ký tự">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Password Confirmation -->
            <div>
                <label class="filter-label">
                    Xác nhận mật khẩu <span class="text-red-500">*</span>
                </label>
                <input type="password" wire:model="password_confirmation"
                       class="input-gold"
                       placeholder="Nhập lại mật khẩu">
                @error('password_confirmation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="button" wire:click="register"
                    wire:loading.attr="disabled"
                    class="btn-primary w-full text-center justify-center disabled:opacity-60"
                    style="padding:0.875rem 1.5rem; display:block;">
                <span wire:loading.remove wire:target="register">Đăng ký tài khoản</span>
                <span wire:loading wire:target="register">Đang xử lý...</span>
            </button>
        </form>
    @endif
</div>
