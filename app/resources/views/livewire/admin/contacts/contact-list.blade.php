<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-700">Danh sách liên hệ</h2>
        <div x-data x-show="$wire.selectedIds.length > 0" x-cloak>
            <button @click="if(confirm('Xóa ' + $wire.selectedIds.length + ' liên hệ đã chọn?')) $wire.bulkDelete()"
                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-medium transition text-sm flex items-center gap-1">
                🗑 Xóa đã chọn (<span x-text="$wire.selectedIds.length"></span>)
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
        <select wire:model.live="status"
                class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
            <option value="">Tất cả</option>
            <option value="unread">Chưa đọc</option>
        </select>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3">
                        <input type="checkbox" wire:model.live="selectAll" class="rounded border-gray-300 text-blue-600">
                    </th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Tên</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">SĐT</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Email</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Sản phẩm</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Nội dung</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Ngày gửi</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Đọc</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($this->contacts as $contact)
                    <tr class="hover:bg-gray-50 {{ !$contact->is_read ? 'font-medium' : '' }}">
                        <td class="px-4 py-3">
                            <input type="checkbox" wire:model.live="selectedIds" value="{{ $contact->id }}"
                                   class="rounded border-gray-300 text-blue-600">
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800">{{ $contact->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $contact->phone ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $contact->email ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            @if($contact->product)
                                <a href="{{ route('product.detail', $contact->product->slug) }}" target="_blank"
                                   class="text-blue-600 hover:underline line-clamp-1 max-w-32">
                                    {{ Str::limit($contact->product->title, 30) }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600 max-w-40">
                            {{ Str::limit($contact->message, 50) }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-xs font-medium {{ $contact->is_read ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                                {{ $contact->is_read ? 'Đã đọc' : 'Chưa đọc' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <button wire:click="viewDetail({{ $contact->id }})"
                                        class="text-blue-600 hover:text-blue-700 text-sm font-medium">Xem</button>
                                @if(!$contact->is_read)
                                    <button wire:click="markRead({{ $contact->id }})"
                                            class="text-green-600 hover:text-green-700 text-sm font-medium">Đã đọc</button>
                                @endif
                                <button wire:click="delete({{ $contact->id }})"
                                        wire:confirm="Xóa liên hệ này?"
                                        class="text-red-600 hover:text-red-700 text-sm font-medium">Xóa</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-10 text-center text-gray-400 text-sm">Không có liên hệ nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $this->contacts->links() }}
        </div>
    </div>

    <!-- Detail Modal -->
    @if($viewContact)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 mx-4">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-semibold text-gray-800">Chi tiết liên hệ</h3>
                <button wire:click="closeDetail" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="space-y-3">
                <div class="flex gap-3">
                    <span class="text-sm text-gray-500 w-24">Họ tên:</span>
                    <span class="text-sm font-medium text-gray-800">{{ $viewContact->name }}</span>
                </div>
                @if($viewContact->phone)
                <div class="flex gap-3">
                    <span class="text-sm text-gray-500 w-24">Điện thoại:</span>
                    <a href="tel:{{ $viewContact->phone }}" class="text-sm font-medium text-blue-600">{{ $viewContact->phone }}</a>
                </div>
                @endif
                @if($viewContact->email)
                <div class="flex gap-3">
                    <span class="text-sm text-gray-500 w-24">Email:</span>
                    <a href="mailto:{{ $viewContact->email }}" class="text-sm font-medium text-blue-600">{{ $viewContact->email }}</a>
                </div>
                @endif
                @if($viewContact->product)
                <div class="flex gap-3">
                    <span class="text-sm text-gray-500 w-24">Sản phẩm:</span>
                    <a href="{{ route('product.detail', $viewContact->product->slug) }}" target="_blank"
                       class="text-sm font-medium text-blue-600 hover:underline">{{ $viewContact->product->title }}</a>
                </div>
                @endif
                <div class="flex gap-3">
                    <span class="text-sm text-gray-500 w-24">Ngày gửi:</span>
                    <span class="text-sm text-gray-700">{{ $viewContact->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div>
                    <span class="text-sm text-gray-500 block mb-2">Nội dung:</span>
                    <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-700 leading-relaxed">
                        {{ $viewContact->message }}
                    </div>
                </div>
            </div>
            <div class="mt-6 flex gap-3">
                @if($viewContact->phone)
                    <a href="tel:{{ $viewContact->phone }}"
                       class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-medium text-center hover:bg-blue-700 transition">
                        Gọi ngay
                    </a>
                @endif
                <button wire:click="closeDetail"
                        class="flex-1 bg-gray-100 text-gray-700 py-2 rounded-lg font-medium hover:bg-gray-200 transition">
                    Đóng
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
