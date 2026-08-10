<div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-700">Danh sách danh mục</h2>
        <div class="flex items-center gap-3">
            <div x-data x-show="$wire.selectedIds.length > 0" x-cloak>
                <button @click="if(confirm('Xóa ' + $wire.selectedIds.length + ' danh mục đã chọn?')) $wire.bulkDelete()"
                        class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-medium transition text-sm flex items-center gap-1">
                    🗑 Xóa đã chọn (<span x-text="$wire.selectedIds.length"></span>)
                </button>
            </div>
            <button wire:click="openCreate"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium transition text-sm">
                + Thêm danh mục
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow p-4 mb-5">
        <div class="flex gap-3">
            <input type="text" wire:model.live="search" placeholder="Tìm danh mục..."
                   class="border border-gray-300 rounded-lg px-3 py-2 flex-1 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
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
                    <th class="px-4 py-3">
                        <input type="checkbox" wire:model.live="selectAll" class="rounded border-gray-300 text-blue-600">
                    </th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">STT</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Tên</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Slug</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Thứ tự</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Trạng thái</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($this->categories as $i => $cat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <input type="checkbox" wire:model.live="selectedIds" value="{{ $cat->id }}"
                                   class="rounded border-gray-300 text-blue-600">
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $this->categories->firstItem() + $i }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-800">{{ $cat->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 font-mono">{{ $cat->slug }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $cat->order }}</td>
                        <td class="px-4 py-3">
                            <button wire:click="toggleActive({{ $cat->id }})"
                                    class="px-2 py-1 rounded text-xs font-medium {{ $cat->is_active ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-500' }}">
                                {{ $cat->is_active ? 'Hiển thị' : 'Ẩn' }}
                            </button>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <button wire:click="openEdit({{ $cat->id }})"
                                        class="text-blue-600 hover:text-blue-700 text-sm font-medium">Sửa</button>
                                <button wire:click="delete({{ $cat->id }})"
                                        wire:confirm="Bạn có chắc muốn xóa danh mục này?"
                                        class="text-red-600 hover:text-red-700 text-sm font-medium">Xóa</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-gray-400 text-sm">Không có danh mục nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $this->categories->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" x-data x-init>
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 mx-4">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-semibold text-gray-800">{{ $editId ? 'Sửa danh mục' : 'Thêm danh mục' }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tên danh mục <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="name"
                           class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                           placeholder="Tên danh mục">
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Thứ tự</label>
                    <input type="number" wire:model="order" min="0"
                           class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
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
