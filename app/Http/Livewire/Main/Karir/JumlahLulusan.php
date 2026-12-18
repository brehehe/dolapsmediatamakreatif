<?php

namespace App\Http\Livewire\Main\Karir;

use App\Models\Alumnus;
use Livewire\Component;

class JumlahLulusan extends Component
{
    public function render()
    {
        return view('livewire.main.karir.jumlah-lulusan',
            [
                'total' => Alumnus::count(),
                'kuliah' => Alumnus::where('totalkuliah', '1')->count(),
                'kerja' => Alumnus::where('totalkerja', '1')->count(),
                'wirausaha' => Alumnus::where('totalberwirausaha', '1')->count(),
            ]
        )
        ->extends('layouts.main.app')
        ->section('content');
    }
}
