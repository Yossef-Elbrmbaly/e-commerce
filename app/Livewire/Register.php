<?php

namespace App\Livewire;

use Livewire\Component;

class Register extends Component
{
    public $name;
    public $email;
    public $password;
    public $phone;

    public function register()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'required|string|max:20',
        ]);

        $user = \App\Models\User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'phone' => $this->phone,
            'role' => 'user',
        ]);

        auth()->login($user);

        session()->flash('message', 'تم إنشاء حسابك بنجاح في taskflow! ✨');

        return redirect()->route('landing');
    }
    public function render()
    {
        return view('livewire.register');
    }
}
