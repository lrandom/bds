<?php

namespace App\Livewire\Frontend;

use App\Models\Contact;
use Livewire\Component;

class ContactForm extends Component
{
    public ?int $productId = null;
    public string $name = '';
    public string $phone = '';
    public string $email = '';
    public string $message = '';
    public bool $submitted = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|min:2|max:100',
            'phone' => 'nullable|regex:/^[0-9]{9,11}$/',
            'email' => 'nullable|email',
            'message' => 'required|min:10|max:1000',
        ];
    }

    protected $messages = [
        'name.required' => 'Vui lòng nhập họ tên.',
        'phone.regex' => 'Số điện thoại không hợp lệ.',
        'email.email' => 'Email không hợp lệ.',
        'message.required' => 'Vui lòng nhập nội dung.',
        'message.min' => 'Nội dung ít nhất 10 ký tự.',
    ];

    public function submit(): void
    {
        $this->validate();
        Contact::create([
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'message' => $this->message,
            'product_id' => $this->productId,
        ]);
        $this->reset(['name', 'phone', 'email', 'message']);
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.frontend.contact-form');
    }
}
