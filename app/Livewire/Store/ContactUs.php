<?php

namespace App\Livewire\Store;

use App\Mail\ContactUsMail;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class ContactUs extends Component
{
    public $name = '';
    public $email = '';
    public $phone = '';
    public $message = '';

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string',
        ]);

        // Send email to the site owner
        // Get the owner email from env or config, defaulting to an admin email
        $ownerEmail = config('mail.from.address', 'admin@example.com');
        
        Mail::to($ownerEmail)->send(new ContactUsMail([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'message' => $this->message,
        ]));

        session()->flash('success', 'Your message has been sent successfully. We will get back to you soon!');

        $this->reset(['name', 'email', 'phone', 'message']);
    }

    public function render()
    {
        return view('livewire.store.contact-us')->layout('components.layouts.store');
    }
}
