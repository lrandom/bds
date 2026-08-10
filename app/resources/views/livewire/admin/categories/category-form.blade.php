<div class="max-w-lg">
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-5 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow p-6 space-y-5">
        <!-- Tên -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tên danh mục <span class="text-red-500">*</span></label>
            <input type="text" wire:model="name"
                   class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                   placeholder="Nhập tên danh mục">
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Thứ tự -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Thứ tự hiển thị</label>
            <input type="number" wire:model="order" min="0"
                   class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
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
                <span wire:loading.remove wire:target="save">{{ $categoryId ? 'Cập nhật' : 'Thêm mới' }}</span>
                <span wire:loading wire:target="save">Đang lưu...</span>
            </button>
            <a href="{{ route('admin.categories.index') }}"
               class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-200 font-medium transition">
                Huỷ
            </a>
        </div>
    </div>
</div>
