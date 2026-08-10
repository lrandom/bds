<div class="space-y-6">
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Section 0: Site Identity -->
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-gray-800 text-lg mb-5 border-b pb-3">Nhận diện website</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tên website</label>
                <input type="text" wire:model="site_name"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 outline-none"
                       placeholder="BDS Cho Thuê">
                @error('site_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
                <input type="file" wire:model="logo" accept="image/*"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full text-sm outline-none">
                @error('logo') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                @if(\App\Models\Setting::get('logo_path'))
                    <div class="mt-2 flex items-center gap-3">
                        <img src="{{ asset('storage/' . \App\Models\Setting::get('logo_path')) }}"
                             alt="Logo hiện tại" class="h-10 object-contain border rounded p-1">
                        <span class="text-xs text-gray-400">Logo hiện tại</span>
                    </div>
                @endif
                @if($logo)
                    <div class="mt-2">
                        <img src="{{ $logo->temporaryUrl() }}" alt="Preview" class="h-10 object-contain border rounded p-1">
                        <span class="text-xs text-gray-400">Preview logo mới</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Section 1: Contact Info -->
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-gray-800 text-lg mb-5 border-b pb-3">Thông tin liên hệ</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hotline</label>
                <input type="text" wire:model="hotline"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                       placeholder="0901234567">
                @error('hotline') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" wire:model="email"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                       placeholder="contact@example.com">
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Facebook URL</label>
                <input type="url" wire:model="facebook_url"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                       placeholder="https://facebook.com/...">
                @error('facebook_url') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Zalo URL</label>
                <input type="url" wire:model="zalo_url"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                       placeholder="https://zalo.me/...">
                @error('zalo_url') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Zalo OA ID</label>
                <input type="text" wire:model="zalo_oa_id"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                       placeholder="Zalo OA ID">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Facebook Page ID</label>
                <input type="text" wire:model="fb_page_id"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                       placeholder="Page ID hoặc username">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ</label>
                <input type="text" wire:model="address"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                       placeholder="Địa chỉ văn phòng">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Giờ làm việc</label>
                <input type="text" wire:model="working_hours"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                       placeholder="Thứ 2 - Thứ 7: 8:00 - 17:00">
            </div>
        </div>
    </div>

    <!-- Section 2: SEO -->
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-gray-800 text-lg mb-5 border-b pb-3">Cài đặt SEO</h3>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    SEO Title <span class="text-gray-400 font-normal">(tối đa 160 ký tự)</span>
                </label>
                <input type="text" wire:model="seo_title"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 outline-none"
                       placeholder="BDS Cho Thuê - Bất Động Sản Cao Cấp">
                <p class="text-xs text-gray-400 mt-1">{{ strlen($seo_title) }}/160 ký tự</p>
                @error('seo_title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Meta Description <span class="text-gray-400 font-normal">(tối đa 300 ký tự)</span>
                </label>
                <textarea wire:model="seo_description" rows="3"
                          class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 outline-none"
                          placeholder="Mô tả ngắn về website hiển thị trên Google..."></textarea>
                <p class="text-xs text-gray-400 mt-1">{{ strlen($seo_description) }}/300 ký tự</p>
                @error('seo_description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keywords</label>
                <input type="text" wire:model="seo_keywords"
                       class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 outline-none"
                       placeholder="bất động sản cho thuê, căn hộ, nhà phố, ...">
                <p class="text-xs text-gray-400 mt-1">Phân cách bằng dấu phẩy</p>
                @error('seo_keywords') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <!-- Section 3: Intro Content -->
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-gray-800 text-lg mb-5 border-b pb-3">Nội dung giới thiệu</h3>
        <div x-data="{
                quill: null,
                init() {
                    this.$nextTick(() => {
                        this.quill = new Quill(this.$refs.editor, {
                            theme: 'snow',
                            modules: {
                                toolbar: [
                                    [{ 'header': [1, 2, 3, false] }],
                                    ['bold', 'italic', 'underline'],
                                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                                    ['link', 'image'],
                                    ['clean']
                                ]
                            }
                        });
                        this.quill.root.innerHTML = this.$wire.intro_content || '';
                        this.quill.on('text-change', () => {
                            this.$wire.set('intro_content', this.quill.root.innerHTML);
                        });
                    });
                }
            }">
            <div wire:ignore x-ref="editor" style="min-height: 250px;"></div>
        </div>
    </div>

    <!-- Save Button -->
    <div class="flex justify-end">
        <button wire:click="save"
                wire:loading.attr="disabled"
                class="bg-blue-600 text-white px-8 py-2.5 rounded-lg hover:bg-blue-700 font-medium transition disabled:opacity-60">
            <span wire:loading.remove wire:target="save">Lưu cài đặt</span>
            <span wire:loading wire:target="save">Đang lưu...</span>
        </button>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.snow.css">
@endpush
