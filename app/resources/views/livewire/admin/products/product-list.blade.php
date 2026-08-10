<div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-700">Danh sách sản phẩm</h2>
        <div class="flex items-center gap-3">
            <div x-data x-show="$wire.selectedIds.length > 0" x-cloak>
                <button @click="if(confirm('Xóa ' + $wire.selectedIds.length + ' sản phẩm đã chọn?')) $wire.bulkDelete()"
                        class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-medium transition text-sm flex items-center gap-1">
                    🗑 Xóa đã chọn (<span x-text="$wire.selectedIds.length"></span>)
                </button>
            </div>
            <a href="{{ route('admin.products.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium transition text-sm">
                + Thêm sản phẩm
            </a>
        </div>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow p-4 mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <input type="text" wire:model.live="search" placeholder="Tìm theo tiêu đề..."
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
            </div>
            <select wire:model.live="category_id"
                    class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                <option value="">Tất cả danh mục</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="status"
                    class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                <option value="">Tất cả trạng thái</option>
                <option value="1">Đang hiển thị</option>
                <option value="0">Đã ẩn</option>
            </select>
            <div class="flex gap-2">
                <select wire:model.live="is_hot"
                        class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                    <option value="">HOT: Tất cả</option>
                    <option value="1">HOT</option>
                    <option value="0">Không HOT</option>
                </select>
                <button wire:click="resetFilters"
                        class="px-3 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 text-sm whitespace-nowrap">
                    Đặt lại
                </button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">
                            <input type="checkbox" wire:model.live="selectAll" class="rounded border-gray-300 text-blue-600">
                        </th>
                        <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Ảnh</th>
                        <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Tiêu đề</th>
                        <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Danh mục</th>
                        <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Tỉnh/TP</th>
                        <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Giá</th>
                        <th class="text-center text-xs font-medium text-gray-500 uppercase px-4 py-3">HOT</th>
                        <th class="text-center text-xs font-medium text-gray-500 uppercase px-4 py-3">Active</th>
                        <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Ngày tạo</th>
                        <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($this->products as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <input type="checkbox" wire:model.live="selectedIds" value="{{ $product->id }}"
                                       class="rounded border-gray-300 text-blue-600">
                            </td>
                            <td class="px-4 py-3">
                                <img src="{{ $product->cover_image }}" alt="{{ $product->title }}"
                                     class="w-14 h-10 object-cover rounded-lg">
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-sm font-medium text-gray-800 line-clamp-1 max-w-48">{{ $product->title }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $product->category?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $product->province?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-blue-600">{{ $product->formatted_price }}</td>
                            <td class="px-4 py-3 text-center">
                                <button wire:click="toggleHot({{ $product->id }})"
                                        class="px-2 py-1 rounded text-xs font-medium {{ $product->is_hot ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $product->is_hot ? 'HOT' : 'No' }}
                                </button>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button wire:click="toggleActive({{ $product->id }})"
                                        class="px-2 py-1 rounded text-xs font-medium {{ $product->is_active ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $product->is_active ? 'Hiển thị' : 'Ẩn' }}
                                </button>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $product->created_at->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="text-blue-600 hover:text-blue-700 text-sm font-medium">Sửa</a>
                                    <button wire:click="delete({{ $product->id }})"
                                            wire:confirm="Bạn có chắc muốn xóa sản phẩm này?"
                                            class="text-red-600 hover:text-red-700 text-sm font-medium">Xóa</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-10 text-center text-gray-400 text-sm">
                                Không tìm thấy sản phẩm nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $this->products->links() }}
        </div>
    </div>
</div>
