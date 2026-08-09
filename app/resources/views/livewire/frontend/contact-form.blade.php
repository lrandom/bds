<div>
    @if($submitted)
        <div class="text-center py-10">
            <div class="w-14 h-14 bg-[#1a2b4a] flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-[#c9a84c]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="text-[#1a2b4a] font-bold text-lg mb-1">Gửi thành công!</h3>
            <p class="text-gray-400 text-sm">Cảm ơn! Chúng tôi sẽ liên hệ với bạn sớm nhất.</p>
        </div>
    @else
        <form wire:submit.prevent="submit" class="space-y-4">

            <!-- Name -->
            <div>
                <label class="filter-label">
                    Họ tên <span class="text-red-400 normal-case">*</span>
                </label>
                <input type="text" wire:model="name"
                       class="input-gold"
                       placeholder="Nguyễn Văn A">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label class="filter-label">Số điện thoại</label>
                <input type="tel" wire:model="phone"
                       class="input-gold"
                       placeholder="0901 234 567">
                @error('phone')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="filter-label">Email</label>
                <input type="email" wire:model="email"
                       class="input-gold"
                       placeholder="email@example.com">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Message -->
            <div>
                <label class="filter-label">
                    Nội dung <span class="text-red-400 normal-case">*</span>
                </label>
                <textarea wire:model="message" rows="4"
                          class="input-gold resize-none"
                          placeholder="Tôi muốn tìm hiểu thêm về bất động sản này..."></textarea>
                @error('message')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    wire:loading.attr="disabled"
                    class="btn-primary w-full text-center justify-center"
                    style="display:block; padding:0.875rem 1.5rem;">
                <span wire:loading.remove>Gửi liên hệ</span>
                <span wire:loading class="flex items-center justify-center gap-2">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Đang gửi...
                </span>
            </button>

        </form>
    @endif
</div>
