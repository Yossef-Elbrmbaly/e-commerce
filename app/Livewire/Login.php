<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;

class Login extends Component
{
    public $email;
    public $password;

    public function login()
    {
        $credentials = $this->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (auth()->attempt($credentials)) {
            session()->regenerate();

            if (auth()->user()->role === 'admin') {
                return redirect()->route('overview-dashboard');
            }

            return redirect()->route('landing');
        }

        session()->flash('error', 'بيانات المستخدم غير صحيحة.');
    }

    public function render()
    {
        return view('livewire.login');
    }
}
