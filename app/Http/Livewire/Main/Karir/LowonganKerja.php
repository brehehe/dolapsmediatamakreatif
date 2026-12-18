<?php

namespace App\Http\Livewire\Main\Karir;

use Livewire\Component;

class LowonganKerja extends Component
{
    public function render()
    {
        return view('livewire.main.karir.lowongan-kerja')
        ->extends('layouts.main.app')
        ->section('content');
    }
}
