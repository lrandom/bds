<div class="flex flex-col lg:flex-row gap-8">
    <!-- Left Sidebar Filters -->
    <div class="lg:w-72 flex-shrink-0">
        <div class="bg-white rounded-xl shadow p-5 space-y-4">
            <h3 class="font-semibold text-gray-800 text-lg border-b pb-3">Bộ lọc tìm kiếm</h3>

            <!-- Category Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Danh mục</label>
                <select wire:model.live="category_id"
                        class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                    <option value="">Tất cả danh mục</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Province Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tỉnh/Thành phố</label>
                <select wire:model.live="province_id"
                        class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                    <option value="">Tất cả tỉnh/TP</option>
                    @foreach($provinces as $province)
                        <option value="{{ $province->id }}">{{ $province->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Direction Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hướng nhà</label>
                <select wire:model.live="direction"
                        class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                    <option value="">Tất cả hướng</option>
                    @foreach($directions as $dir)
                        <option value="{{ $dir }}">{{ $dir }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Price Range Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Khoảng giá</label>
                <select wire:model.live="price_range"
                        class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                    <option value="">Tất cả mức giá</option>
                    @foreach($priceRanges as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Sort -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sắp xếp</label>
                <select wire:model.live="sort"
                        class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                    <option value="latest">Mới nhất</option>
                    <option value="price_asc">Giá tăng dần</option>
                    <option value="price_desc">Giá giảm dần</option>
                </select>
            </div>

            <!-- Reset Button -->
            <button wire:click="resetFilters"
                    class="w-full bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 font-medium transition text-sm">
                Đặt lại bộ lọc
            </button>
        </div>

        <!-- HOT Products Sidebar -->
        @if($this->hotProducts->isNotEmpty())
        <div class="bg-white rounded-xl shadow p-5 mt-5">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                BDS HOT
                <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded">HOT</span>
            </h3>
            <div class="space-y-3">
                @foreach($this->hotProducts as $hot)
                    <a href="{{ route('product.detail', $hot->slug) }}" class="flex gap-3 group">
                        <img src="{{ $hot->cover_image }}" alt="{{ $hot->title }}"
                             class="w-16 h-14 object-cover rounded-lg flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 line-clamp-2 group-hover:text-blue-600">{{ $hot->title }}</p>
                            <p class="text-xs text-blue-600 font-bold mt-1">{{ $hot->formatted_price }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Right Product Grid -->
    <div class="flex-1 min-w-0">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-semibold text-gray-800">Danh sách BDS cho thuê</h2>
            <span class="text-sm text-gray-500">
                Tìm thấy <strong>{{ $this->products->total() }}</strong> bất động sản
            </span>
        </div>

        <!-- Loading Overlay -->
        <div wire:loading class="text-center py-8">
            <div class="inline-flex items-center gap-2 text-blue-600">
                <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Đang tải...</span>
            </div>
        </div>

        <div wire:loading.remove>
            @if($this->products->isEmpty())
                <div class="text-center py-16 text-gray-400">
                    <div class="text-5xl mb-4">🏠</div>
                    <p class="text-lg font-medium">Không tìm thấy bất động sản nào</p>
                    <p class="text-sm mt-1">Hãy thử thay đổi bộ lọc tìm kiếm</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach($this->products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $this->products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
