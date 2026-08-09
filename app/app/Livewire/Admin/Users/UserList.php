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

    public function delete(int $id): void
    {
        User::findOrFail($id)->delete();
        session()->flash('success', 'Đã xóa người dùng.');
    }

    public function render()
    {
        return view('livewire.admin.users.user-list');
    }
}
