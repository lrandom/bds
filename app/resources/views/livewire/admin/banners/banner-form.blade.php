<div class="max-w-lg">
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-5 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow p-6 space-y-5">
        <!-- Tiêu đề -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề</label>
            <input type="text" wire:model="title"
                   class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                   placeholder="Tiêu đề banner (không bắt buộc)">
        </div>

        <!-- Link -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Link</label>
            <input type="text" wire:model="link"
                   class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                   placeholder="https://...">
            @error('link') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Vị trí + Thứ tự -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Vị trí <span class="text-red-500">*</span></label>
                <select wire:model="position"
                        class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    <option value="home">Trang chủ</option>
                    <option value="listing">Cho thuê</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Thứ tự</label>
                <input type="number" wire:model="order" min="0"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
        </div>

        <!-- Hình ảnh -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Hình ảnh {{ $bannerId ? '(để trống để giữ ảnh cũ)' : '' }}
                @if(!$bannerId) <span class="text-red-500">*</span> @endif
            </label>

            @if($existingImage && !$image)
                <div class="mb-3">
                    <p class="text-xs text-gray-500 mb-1">Ảnh hiện tại:</p>
                    <img src="{{ asset('storage/' . $existingImage) }}" class="h-28 object-cover rounded-lg">
                </div>
            @endif

            <input type="file" wire:model="image" accept="image/*"
                   class="block w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100 cursor-pointer">
            <p class="text-xs text-gray-400 mt-1">Tối đa 5MB</p>
            @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror

            @if($image)
                <div class="mt-2">
                    <img src="{{ $image->temporaryUrl() }}" class="h-28 object-cover rounded-lg">
                </div>
            @endif
            <div wire:loading wire:target="image" class="text-sm text-blue-600 mt-1">Đang tải...</div>
        </div>

        <!-- Trạng thái -->
        <div>
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" wire:model="is_active" class="w-4 h-4 rounded text-blue-600">
                <span class="text-sm font-medium text-gray-700">Hiển thị</span>
            </label>
        </div>

        <!-- Buttons -->
        <div class="flex gap-3 pt-2">
            <button type="button" wire:click="save"
                    wire:loading.attr="disabled"
                    class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 font-medium transition disabled:opacity-60 cursor-pointer">
                <span wire:loading.remove wire:target="save">{{ $bannerId ? 'Cập nhật' : 'Thêm mới' }}</span>
                <span wire:loading wire:target="save">Đang lưu...</span>
            </button>
            <a href="{{ route('admin.banners.index') }}"
               class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-200 font-medium transition">
                Huỷ
            </a>
        </div>
    </div>
</div>
