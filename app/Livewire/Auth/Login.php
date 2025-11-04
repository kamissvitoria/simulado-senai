<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email;
    public $password;

    protected $rules = [
        'email' => 'required|email|max:255',
        'password' => 'required|min:4',
    ];


    protected $messages = [
        'email.required' => 'O E-mail é obrigatório',
        'email.email' => 'O formato do email é invalido',
        'password.required' => 'A senha é obrigatória',
        'password.min' => 'O número mínimo de 4 caracteres'
    ];

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate();

            if (Auth::user()) {
                return redirect()->route('user.dashboard');
            }
        }
        session()->flash('error', 'Email ou senha incorreta');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
