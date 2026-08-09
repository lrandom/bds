<div class="space-y-6">
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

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

    <!-- Section 2: Intro Content -->
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-gray-800 text-lg mb-5 border-b pb-3">Nội dung giới thiệu</h3>
        <div x-data="{
                quill: null,
                init() {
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
                    this.quill.root.innerHTML = $wire.intro_content || '';
                    this.quill.on('text-change', () => {
                        $wire.set('intro_content', this.quill.root.innerHTML);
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
