<div class="flex flex-col lg:flex-row gap-8">

    <!-- Left Sidebar Filters -->
    <div class="lg:w-72 shrink-0">

        <!-- Filter Panel -->
        <div class="bg-white shadow-sm border border-gray-100" style="border-radius:2px;">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-[#1a2b4a] font-bold text-sm uppercase tracking-widest flex items-center gap-2">
                    <svg width="14" height="14" fill="none" stroke="#c9a84c" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M3 4h18M7 12h10M11 20h2"/>
                    </svg>
                    Bộ lọc
                    @php
                        $activeCount = collect([$category_id, $province_id, $direction, $price_range])->filter()->count();
                    @endphp
                    @if($activeCount > 0)
                        <span class="inline-flex items-center justify-center w-5 h-5 rounded-full text-[10px] font-bold text-white" style="background:#c9a84c;">{{ $activeCount }}</span>
                    @endif
                </h3>
            </div>

            <div class="p-5 space-y-5">

                <!-- Category Filter -->
                <div class="filter-group">
                    <label class="filter-label">Danh mục</label>
                    <select wire:model.live="category_id" class="filter-select">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Province Filter -->
                <div class="filter-group">
                    <label class="filter-label">Tỉnh / Thành phố</label>
                    <select wire:model.live="province_id" class="filter-select">
                        <option value="">Tất cả tỉnh / TP</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}">{{ $province->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Direction Filter -->
                <div class="filter-group">
                    <label class="filter-label">Hướng nhà</label>
                    <select wire:model.live="direction" class="filter-select">
                        <option value="">Tất cả hướng</option>
                        @foreach($directions as $dir)
                            <option value="{{ $dir }}">{{ $dir }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Price Range Filter -->
                <div class="filter-group">
                    <label class="filter-label">Khoảng giá</label>
                    <select wire:model.live="price_range" class="filter-select">
                        <option value="">Tất cả mức giá</option>
                        @foreach($priceRanges as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Sort -->
                <div class="pb-0">
                    <label class="filter-label">Sắp xếp</label>
                    <select wire:model.live="sort" class="filter-select">
                        <option value="latest">Mới nhất</option>
                        <option value="price_asc">Giá tăng dần</option>
                        <option value="price_desc">Giá giảm dần</option>
                    </select>
                </div>

                <!-- Reset -->
                <button wire:click="resetFilters"
                        class="w-full border border-gray-200 text-gray-500 text-xs uppercase tracking-widest font-semibold py-2.5 hover:border-[#c9a84c] hover:text-[#c9a84c] transition-all duration-200">
                    Đặt lại bộ lọc
                </button>

            </div>
        </div>

        <!-- HOT Products Sidebar -->
        @if($this->hotProducts->isNotEmpty())
        <div class="bg-white shadow-sm border border-gray-100 mt-5" style="border-radius:2px;">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="text-[#1a2b4a] font-bold text-sm uppercase tracking-widest flex items-center gap-2">
                    <span class="badge-hot">HOT</span>
                    BDS Nổi Bật
                </h3>
            </div>
            <div class="p-4 space-y-4">
                @foreach($this->hotProducts as $hot)
                    <a href="{{ route('product.detail', $hot->slug) }}"
                       class="flex gap-3 group">
                        <div class="w-16 h-14 shrink-0 overflow-hidden" style="border-radius:1px;">
                            <img src="{{ $hot->cover_image }}" alt="{{ $hot->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[0.8rem] font-semibold text-[#1a2b4a] line-clamp-2 group-hover:text-[#c9a84c] transition-colors leading-snug">
                                {{ $hot->title }}
                            </p>
                            <p class="text-xs text-[#c9a84c] font-bold mt-1">{{ $hot->formatted_price }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Right Product Grid -->
    <div class="flex-1 min-w-0">

        <!-- Top Bar -->
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
            <div>
                <p class="section-label" style="font-size:0.65rem; letter-spacing:0.15em;">Danh sách</p>
                <h2 class="text-lg font-bold text-[#1a2b4a] mt-0.5">BDS Cho Thuê</h2>
            </div>
            <span class="text-xs text-gray-400 bg-[#f8f7f4] px-3 py-1.5 border border-gray-200">
                <strong class="text-[#1a2b4a]">{{ $this->products->total() }}</strong> bất động sản
            </span>
        </div>

        <!-- Loading Skeleton -->
        <div wire:loading>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @for($i = 0; $i < 4; $i++)
                    <div>
                        <div class="skeleton w-full" style="height:200px;"></div>
                        <div class="bg-white p-4 space-y-3 border border-gray-100 border-t-0">
                            <div class="skeleton h-4 w-3/4 rounded"></div>
                            <div class="skeleton h-4 w-1/2 rounded"></div>
                            <div class="skeleton h-3 w-full rounded"></div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <!-- Results -->
        <div wire:loading.remove>
            @if($this->products->isEmpty())
                <div class="text-center py-20 border border-dashed border-gray-200 bg-white">
                    <svg width="48" height="48" fill="none" stroke="#d1c5a8" stroke-width="1.5" viewBox="0 0 24 24" class="mx-auto mb-4">
                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                        <path d="M9 22V12h6v10"/>
                    </svg>
                    <p class="text-[#1a2b4a] font-semibold">Không tìm thấy bất động sản nào</p>
                    <p class="text-sm text-gray-400 mt-1">Hãy thử thay đổi bộ lọc tìm kiếm</p>
                    <button wire:click="resetFilters"
                            class="mt-4 btn-primary" style="font-size:0.75rem; padding:0.5rem 1.25rem;">
                        Xóa bộ lọc
                    </button>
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
