<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Contact;

class Contacts extends Component
{
    public $contacts;
    public function mount()
    {
        $this->contacts = Contact::all();
    }
    public function render()
    {
        return view('livewire.contacts');
    }
}
