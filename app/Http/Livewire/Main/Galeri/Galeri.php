<?php

namespace App\Http\Livewire\Main\Galeri;

use App\Models\CategoryGallery;
use App\Models\Gallery;
use Livewire\Component;

class Galeri extends Component
{
    public function render()
    {
        return view('livewire.main.galeri.galeri',
            [
                'categorygallery' => CategoryGallery::get(),
                'galeri' => Gallery::get(),
            ])
            ->extends('layouts.main.app')
            ->section('content');
    }
}
