<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-700">Danh sách Banner</h2>
        <a href="{{ route('admin.banners.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium transition text-sm">
            + Thêm banner
        </a>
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
                                <a href="{{ route('admin.banners.edit', $banner->id) }}"
                                   class="text-blue-600 hover:text-blue-700 text-sm font-medium">Sửa</a>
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

</div>
