<div>
    <!-- Flash -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-5 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Main Info -->
        <div class="lg:col-span-2 space-y-5">
            <!-- Basic Info -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Thông tin cơ bản</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề <span class="text-red-500">*</span></label>
                        <input type="text" wire:model.live="title"
                               class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                               placeholder="Nhập tiêu đề sản phẩm">
                        @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                        <input type="text" wire:model="slug"
                               class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-gray-50">
                        @error('slug') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Danh mục</label>
                            <select wire:model="category_id"
                                    class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                <option value="">Chọn danh mục</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tỉnh/Thành phố</label>
                            <select wire:model="province_id"
                                    class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                <option value="">Chọn tỉnh/TP</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->id }}">{{ $province->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Giá</label>
                            <input type="number" wire:model="price" step="0.01" min="0"
                                   class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                   placeholder="0">
                            @error('price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Đơn vị giá</label>
                            <input type="text" wire:model="price_unit"
                                   class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                   placeholder="triệu/tháng">
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Diện tích (m²)</label>
                            <input type="number" wire:model="area" step="0.01" min="0"
                                   class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                   placeholder="0">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phòng ngủ</label>
                            <input type="number" wire:model="bedrooms" min="0"
                                   class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                   placeholder="0">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phòng WC</label>
                            <input type="number" wire:model="bathrooms" min="0"
                                   class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                   placeholder="0">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hướng nhà</label>
                            <select wire:model="direction"
                                    class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                <option value="">Chọn hướng</option>
                                @foreach($directions as $dir)
                                    <option value="{{ $dir }}">{{ $dir }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ</label>
                            <input type="text" wire:model="address"
                                   class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                   placeholder="Số nhà, đường, phường...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description (Quill) -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Mô tả chi tiết</h3>
                <div x-data="{
                        quill: null,
                        init() {
                            this.$nextTick(() => {
                                this.quill = new Quill(this.$refs.editor, {
                                    theme: 'snow',
                                    modules: {
                                        toolbar: [
                                            ['bold', 'italic', 'underline'],
                                            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                                            ['link'],
                                            ['clean']
                                        ]
                                    }
                                });
                                this.quill.root.innerHTML = this.$wire.description || '';
                                this.quill.on('text-change', () => {
                                    this.$wire.set('description', this.quill.root.innerHTML);
                                });
                            });
                        }
                    }">
                    <div wire:ignore x-ref="editor" style="min-height: 200px;"></div>
                </div>
            </div>

            <!-- SEO -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4">SEO</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                        <input type="text" wire:model="meta_title"
                               class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                               placeholder="Tiêu đề SEO">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                        <textarea wire:model="meta_description" rows="3"
                                  class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"
                                  placeholder="Mô tả SEO (tối đa 500 ký tự)"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Settings + Images -->
        <div class="space-y-5">
            <!-- Settings -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Cài đặt</h3>
                <div class="space-y-3">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" wire:model="is_hot" class="w-4 h-4 rounded text-red-500">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Đánh dấu HOT</span>
                            <p class="text-xs text-gray-400">Hiển thị nhãn HOT trên sản phẩm</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" wire:model="is_active" class="w-4 h-4 rounded text-blue-600">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Hiển thị</span>
                            <p class="text-xs text-gray-400">Cho phép xem trên trang công khai</p>
                        </div>
                    </label>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100">
                    <button wire:click="save"
                            wire:loading.attr="disabled"
                            class="w-full bg-blue-600 text-white px-4 py-2.5 rounded-lg hover:bg-blue-700 font-medium transition disabled:opacity-60">
                        <span wire:loading.remove wire:target="save">Lưu sản phẩm</span>
                        <span wire:loading wire:target="save">Đang lưu...</span>
                    </button>
                    <a href="{{ route('admin.products.index') }}"
                       class="block w-full mt-2 text-center bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-200 font-medium transition text-sm">
                        Huỷ
                    </a>
                </div>
            </div>

            <!-- Image Upload -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Hình ảnh</h3>

                <!-- Existing Images -->
                @if(!empty($existingImages))
                <div class="mb-4">
                    <p class="text-sm text-gray-500 mb-2">Ảnh hiện tại:</p>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach($existingImages as $img)
                            <div class="relative group">
                                <img src="{{ $img['url'] }}" class="w-full h-20 object-cover rounded-lg">
                                <button wire:click="deleteImage({{ $img['id'] }})"
                                        wire:confirm="Xóa ảnh này?"
                                        class="absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full text-xs opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                    ×
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Upload New Images -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Thêm ảnh mới</label>
                    <input type="file" wire:model="newImages" multiple accept="image/*"
                           class="block w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-400 mt-1">Tối đa 5MB mỗi ảnh</p>
                </div>

                <!-- New Images Preview -->
                @if(!empty($newImages))
                    <div class="mt-3 grid grid-cols-3 gap-2">
                        @foreach($newImages as $image)
                            <img src="{{ $image->temporaryUrl() }}" class="w-full h-20 object-cover rounded-lg">
                        @endforeach
                    </div>
                @endif

                <div wire:loading wire:target="newImages" class="mt-2 text-sm text-blue-600">
                    Đang tải ảnh...
                </div>
            </div>
        </div>
    </div>
</div>

@push('head')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.snow.css">
<script src="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.js"></script>
@endpush
