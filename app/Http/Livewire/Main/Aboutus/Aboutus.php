<?php

namespace App\Http\Livewire\Main\Aboutus;

use App\Models\AboutUs as ModelsAboutUs;
use App\Models\Alumnus;
use Livewire\Component;

class Aboutus extends Component
{
    public function render()
    {
        return view('livewire.main.aboutus.aboutus',
            [
                'aboutus' => ModelsAboutUs::find(1),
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
