<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-700">Danh sách người dùng</h2>
        <div x-data x-show="$wire.selectedIds.length > 0" x-cloak>
            <button @click="if(confirm('Xóa ' + $wire.selectedIds.length + ' người dùng đã chọn?')) $wire.bulkDelete()"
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
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <input type="text" wire:model.live="search" placeholder="Tìm theo tên hoặc email..."
                   class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
            <select wire:model.live="status"
                    class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                <option value="">Tất cả trạng thái</option>
                <option value="active">Hoạt động</option>
                <option value="pending">Chờ duyệt</option>
                <option value="blocked">Bị khóa</option>
            </select>
            <select wire:model.live="role"
                    class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                <option value="">Tất cả vai trò</option>
                <option value="admin">Admin</option>
                <option value="user">User</option>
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
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Tên</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Email</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Role</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Trạng thái</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Ngày tạo</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($this->users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            @if($user->role !== 'admin')
                                <input type="checkbox" wire:model.live="selectedIds" value="{{ $user->id }}"
                                       class="rounded border-gray-300 text-blue-600">
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-semibold text-sm">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="text-sm font-medium text-gray-800">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-xs font-medium {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-600' : 'bg-gray-100 text-gray-600' }}">
                                {{ $user->role === 'admin' ? 'Admin' : 'User' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $statusColors = [
                                    'active' => 'bg-green-100 text-green-600',
                                    'pending' => 'bg-yellow-100 text-yellow-600',
                                    'blocked' => 'bg-red-100 text-red-600',
                                ];
                                $statusLabels = ['active' => 'Hoạt động', 'pending' => 'Chờ duyệt', 'blocked' => 'Bị khóa'];
                            @endphp
                            <span class="px-2 py-1 rounded text-xs font-medium {{ $statusColors[$user->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $statusLabels[$user->status] ?? $user->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                @if($user->status === 'pending')
                                    <button wire:click="approve({{ $user->id }})"
                                            class="text-green-600 hover:text-green-700 text-sm font-medium">Duyệt</button>
                                @endif
                                @if($user->status === 'active' && $user->role !== 'admin')
                                    <button wire:click="block({{ $user->id }})"
                                            wire:confirm="Block người dùng này?"
                                            class="text-yellow-600 hover:text-yellow-700 text-sm font-medium">Block</button>
                                @endif
                                @if($user->status === 'blocked')
                                    <button wire:click="unblock({{ $user->id }})"
                                            class="text-blue-600 hover:text-blue-700 text-sm font-medium">Bỏ block</button>
                                @endif
                                @if($user->role !== 'admin')
                                    <button wire:click="delete({{ $user->id }})"
                                            wire:confirm="Xóa người dùng này?"
                                            class="text-red-600 hover:text-red-700 text-sm font-medium">Xóa</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-gray-400 text-sm">Không tìm thấy người dùng nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $this->users->links() }}
        </div>
    </div>
</div>
