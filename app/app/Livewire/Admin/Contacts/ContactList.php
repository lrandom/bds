<?php

namespace App\Livewire\Admin\Contacts;

use App\Models\Contact;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ContactList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public string $status = '';
    public ?Contact $viewContact = null;

    public function updatingStatus(): void { $this->resetPage(); }

    #[Computed]
    public function contacts()
    {
        return Contact::with('product')
            ->when($this->status === 'unread', fn($q) => $q->where('is_read', false))
            ->latest()
            ->paginate(20);
    }

    public function markRead(int $id): void
    {
        Contact::findOrFail($id)->update(['is_read' => true]);
    }

    public function delete(int $id): void
    {
        Contact::findOrFail($id)->delete();
        if ($this->viewContact?->id === $id) {
            $this->viewContact = null;
        }
        session()->flash('success', 'Đã xóa liên hệ.');
    }

    public function viewDetail(int $id): void
    {
        $this->viewContact = Contact::with('product')->findOrFail($id);
        if (!$this->viewContact->is_read) {
            $this->viewContact->update(['is_read' => true]);
            $this->viewContact->refresh();
        }
    }

    public function closeDetail(): void
    {
        $this->viewContact = null;
    }

    public function render()
    {
        return view('livewire.admin.contacts.contact-list');
    }
}
