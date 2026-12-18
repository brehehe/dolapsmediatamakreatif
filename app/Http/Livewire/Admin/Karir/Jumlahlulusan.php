<?php

namespace App\Http\Livewire\Admin\Karir;

use Livewire\Component;

class Jumlahlulusan extends Component
{
    public function render()
    {
        return view('livewire.admin.karir.jumlahlulusan')
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
