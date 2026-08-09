<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-700">Danh sách Banner</h2>
        <button wire:click="openCreate"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium transition text-sm">
            + Thêm banner
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow p-4 mb-5">
        <div class="flex gap-3">
            <select wire:model.live="position"
                    class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                <option value="">Tất cả vị trí</option>
                <option value="home">Trang chủ</option>
                <option value="listing">Cho thuê</option>
            </select>
            <select wire:model.live="status"
                    class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                <option value="">Tất cả trạng thái</option>
                <option value="1">Đang hiển thị</option>
                <option value="0">Đã ẩn</option>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Ảnh</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Tiêu đề</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Vị trí</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Thứ tự</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Trạng thái</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($this->banners as $banner)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            @if($banner->image_path)
                                <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}"
                                     class="w-24 h-14 object-cover rounded-lg">
                            @else
                                <div class="w-24 h-14 bg-gray-200 rounded-lg flex items-center justify-center text-xs text-gray-400">No image</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800">{{ $banner->title ?: '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-xs font-medium {{ $banner->position === 'home' ? 'bg-blue-100 text-blue-600' : 'bg-purple-100 text-purple-600' }}">
                                {{ $banner->position === 'home' ? 'Trang chủ' : 'Cho thuê' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $banner->order }}</td>
                        <td class="px-4 py-3">
                            <button wire:click="toggleActive({{ $banner->id }})"
                                    class="px-2 py-1 rounded text-xs font-medium {{ $banner->is_active ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-500' }}">
                                {{ $banner->is_active ? 'Hiển thị' : 'Ẩn' }}
                            </button>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <button wire:click="openEdit({{ $banner->id }})"
                                        class="text-blue-600 hover:text-blue-700 text-sm font-medium">Sửa</button>
                                <button wire:click="delete({{ $banner->id }})"
                                        wire:confirm="Xóa banner này?"
                                        class="text-red-600 hover:text-red-700 text-sm font-medium">Xóa</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400 text-sm">Không có banner nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $this->banners->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 mx-4">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-semibold text-gray-800">{{ $editId ? 'Sửa banner' : 'Thêm banner' }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề</label>
                    <input type="text" wire:model="title"
                           class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                           placeholder="Tiêu đề banner (không bắt buộc)">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Link</label>
                    <input type="url" wire:model="link"
                           class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                           placeholder="https://...">
                    @error('link') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Vị trí <span class="text-red-500">*</span></label>
                        <select wire:model="modalPosition"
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
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Hình ảnh {{ $editId ? '(để trống để giữ ảnh cũ)' : '' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="file" wire:model="image" accept="image/*"
                           class="block w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100">
                    @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    @if($image)
                        <div class="mt-2">
                            <img src="{{ $image->temporaryUrl() }}" class="h-28 object-cover rounded-lg">
                        </div>
                    @endif
                    <div wire:loading wire:target="image" class="text-sm text-blue-600 mt-1">Đang tải...</div>
                </div>
                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="is_active" class="w-4 h-4 rounded text-blue-600">
                        <span class="text-sm font-medium text-gray-700">Hiển thị</span>
                    </label>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button wire:click="save"
                        class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 font-medium transition">
                    Lưu
                </button>
                <button wire:click="closeModal"
                        class="flex-1 bg-gray-100 text-gray-700 py-2 rounded-lg hover:bg-gray-200 font-medium transition">
                    Huỷ
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
