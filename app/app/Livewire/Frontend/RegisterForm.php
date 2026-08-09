<?php

namespace App\Livewire\Frontend;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class RegisterForm extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $submitted = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ];
    }

    protected $messages = [
        'email.unique' => 'Email này đã được đăng ký.',
        'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        'password.min' => 'Mật khẩu ít nhất 8 ký tự.',
    ];

    public function updatedEmail(): void
    {
        $this->validateOnly('email');
    }

    public function register(): void
    {
        $this->validate();
        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'user',
            'status' => 'pending',
        ]);
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.frontend.register-form');
    }
}
