<?php

namespace App\Http\Livewire\Main\Kontak;

use App\Models\Configuration;
use App\Models\Contact;
use Livewire\Component;

class Hubin extends Component
{
    public $name, $email, $subject, $phone, $message, $data_id;

    public function updated($name)
    {
        $this->validateOnly($name, [
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'phone' => 'required|numeric',
            'message' => 'required',
        ]);
    }

    public function submit()
    {
        $this->validate(
            [
                'name' => 'required',
                'email' => 'required|email',
                'subject' => 'required',
                'phone' => 'required|numeric',
                'message' => 'required',
            ]
        );

        Contact::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'name' => $this->name,
                'email' => $this->email,
                'subject' => $this->subject,
                'phone' => $this->phone,
                'message' => $this->message,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Input Berhasil !",
        ]);

        $this->clear();
    }

    public function clear()
    {
        $this->reset('name', 'email', 'subject', 'phone', 'message');
    }

    public function render()
    {
        return view('livewire.main.kontak.hubin',
            [
                'config' => Configuration::first(),
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}
