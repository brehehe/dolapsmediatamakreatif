<?php

namespace App\Http\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $username;
    public $password;
    public $remember = false;

    protected $messages = [
        'username.required' => 'Harap isi Username or E-Mail !',
        'password.required' => 'Harap isi Password !',
    ];

    public function updated($name)
    {
        $this->validateOnly($name, [
            'username'  => 'required',
            'password'  => 'required'
        ]);
    }

    public function login()
    {
        $this->validate([
            'username'  => 'required',
            'password'  => 'required'
        ]);

        $fieldType = filter_var($this->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        if (Auth::attempt([$fieldType => $this->username, 'password'=> $this->password], $this->remember)) {

            if (auth()->user()->role == 'super_admin') {
                return redirect('/superadmin');
            } else {
                return redirect('/admin');
            }

        } else {

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'error', 'message' => "Alamat Email atau Password Anda salah!"
            ]);
        }
    }

    public function render()
    {
        return view('livewire.auth.login')
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
