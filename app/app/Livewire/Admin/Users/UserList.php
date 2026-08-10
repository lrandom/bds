<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class UserList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public string $search = '';
    public string $status = '';
    public string $role = '';
    public array $selectedIds = [];
    public bool $selectAll = false;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }
    public function updatingRole(): void { $this->resetPage(); }

    #[Computed]
    public function users()
    {
        return User::when($this->search, fn($q) => $q->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%");
            }))
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->when($this->role, fn($q) => $q->where('role', $this->role))
            ->latest()
            ->paginate(20);
    }

    public function approve(int $id): void
    {
        User::findOrFail($id)->update(['status' => 'active']);
    }

    public function block(int $id): void
    {
        User::findOrFail($id)->update(['status' => 'blocked']);
    }

    public function unblock(int $id): void
    {
        User::findOrFail($id)->update(['status' => 'active']);
    }

    public function updatedSelectAll(bool $value): void
    {
        $this->selectedIds = $value
            ? $this->users->filter(fn($u) => $u->role !== 'admin')->pluck('id')->map(fn($id) => (string) $id)->toArray()
            : [];
    }

    public function updatedSelectedIds(): void
    {
        $this->selectAll = false;
    }

    public function delete(int $id): void
    {
        User::findOrFail($id)->delete();
        session()->flash('success', 'Đã xóa người dùng.');
    }

    public function bulkDelete(): void
    {
        if (empty($this->selectedIds)) return;
        $count = count($this->selectedIds);
        User::whereIn('id', $this->selectedIds)->where('role', '!=', 'admin')->delete();
        $this->selectedIds = [];
        $this->selectAll = false;
        session()->flash('success', "Đã xóa {$count} người dùng.");
    }

    public function render()
    {
        return view('livewire.admin.users.user-list');
    }
}
