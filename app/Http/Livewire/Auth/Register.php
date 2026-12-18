<?php

namespace App\Http\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Register extends Component
{
    public $name;
    public $username;
    public $email;
    public $password;
    public $password_confirmation;
    public $registered = 0;

    protected $messages = [
        'name.required' => 'Harap isi Nama !',
        'username.required' => 'Harap isi Username !',
        'email.required' => 'Harap isi E-Mail !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'password.required' => 'Harap isi Password !',
        'password_confirmation.required' => 'Harap Ulangi Password !',
        'password_confirmation.same' => 'Harus Sama dengan Password !',
    ];

    public function updated($name)
    {
        $this->validateOnly($name, [
            'name' => 'required',
            'username' => 'required|string|regex:/^[A-Za-z0-9]+(?:[_-][A-Za-z0-9]+)*$/|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|regex:/^[A-Za-z0-9]+(?:[_-][A-Za-z0-9]+)*$/',
            'password_confirmation' => 'required|same:password|min:6|regex:/^[A-Za-z0-9]+(?:[_-][A-Za-z0-9]+)*$/',
        ]);
    }

    public function mount()
    {
        if (auth()->user()) {

            return redirect('/admin');
        }
    }

    public function register()
    {
        $this->validate([
            'name' => 'required',
            'username' => 'required|string|regex:/^[A-Za-z0-9]+(?:[_-][A-Za-z0-9]+)*$/|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|regex:/^[A-Za-z0-9]+(?:[_-][A-Za-z0-9]+)*$/',
            'password_confirmation' => 'required|same:password|min:6|regex:/^[A-Za-z0-9]+(?:[_-][A-Za-z0-9]+)*$/',
        ]);

        $user = User::create([
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'role' => 'siswa',
            'password' => Hash::make($this->password),
        ]);

        $this->dispatchBrowserEvent('alert', [
            'timer' => 1500, 'type' => 'success', 'message' => "Akun Anda Telah Terdaftar!",
        ]);
        $this->registered = 1;
    }

    public function render()
    {
        return view('livewire.auth.register')
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
