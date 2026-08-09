<div>
    @if($submitted)
        <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="text-green-700 font-semibold text-xl mb-2">Đăng ký thành công!</h3>
            <p class="text-green-600 text-sm">
                Tài khoản của bạn đang chờ admin xét duyệt.<br>
                Chúng tôi sẽ thông báo qua email khi tài khoản được kích hoạt.
            </p>
        </div>
    @else
        <form class="space-y-4">
            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Họ tên <span class="text-red-500">*</span>
                </label>
                <input type="text" wire:model="name"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       placeholder="Nguyễn Văn A">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Email <span class="text-red-500">*</span>
                </label>
                <input type="email" wire:model.live="email"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       placeholder="email@example.com">
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Mật khẩu <span class="text-red-500">*</span>
                </label>
                <input type="password" wire:model="password"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       placeholder="Tối thiểu 8 ký tự">
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Password Confirmation -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Xác nhận mật khẩu <span class="text-red-500">*</span>
                </label>
                <input type="password" wire:model="password_confirmation"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       placeholder="Nhập lại mật khẩu">
            </div>

            <button type="button" wire:click="register"
                    wire:loading.attr="disabled"
                    class="w-full bg-blue-600 text-white py-2.5 rounded-lg hover:bg-blue-700 font-medium transition disabled:opacity-60">
                <span wire:loading.remove wire:target="register">Đăng ký</span>
                <span wire:loading wire:target="register">Đang xử lý...</span>
            </button>
        </form>
    @endif
</div>
