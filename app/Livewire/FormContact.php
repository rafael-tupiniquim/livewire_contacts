<?php

namespace App\Livewire;

use Livewire\Component;

class FormContact extends Component
{

    public $name, $mail, $phone;

    public  function  NewContact()
    {

        // validation

        $this->validate([
            "name"=> 'required|min:3|max:50',
            "email"=> 'required|email|min:5|max:50',
            "phone"=> 'required|min:5|max:20',
        ]);
    }
    public function render()
    {
        return view('livewire.form-contact');
    }
}
