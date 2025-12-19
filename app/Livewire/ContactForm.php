<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ContactMessage;
use Livewire\Attributes\Validate;

class ContactForm extends Component
{
    #[Validate('required|min:3')]
    public $name = '';

    #[Validate('required|email')]
    public $email = '';

    #[Validate('nullable')]
    public $phone = '';

    #[Validate('required|min:3')]
    public $subject = '';

    #[Validate('required|min:10')]
    public $message = '';

    public $success = false;

    public function submit()
    {
        $this->validate();

        ContactMessage::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'subject' => $this->subject,
            'message' => $this->message,
        ]);

        $this->success = true;

        $this->reset(['name', 'email', 'phone', 'subject', 'message']);

        session()->flash('message', 'Pesan Anda berhasil terkirim! Kami akan segera menghubungi Anda.');
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
