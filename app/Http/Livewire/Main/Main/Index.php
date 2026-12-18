<?php

namespace App\Http\Livewire\Main\Main;

use App\Models\AboutUs;
use App\Models\Alumnus;
use App\Models\Blog;
use App\Models\CategoryGallery;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Header;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.main.main.index'
            ,
            [
                'aboutus' => AboutUs::find(1),
                'blog' => Blog::get(),
                'categorygallery' => CategoryGallery::get(),
                'gallery' => Gallery::get(),
                'question' => Question::get(),
                'event' => Event::get(),
                'header' => Header::get(),
                'total' => Alumnus::count(),
                'kuliah' => Alumnus::where('totalkuliah', '1')->count(),
                'kerja' => Alumnus::where('totalkerja', '1')->count(),
                'wirausaha' => Alumnus::where('totalberwirausaha', '1')->count(),
            ])
            ->extends('layouts.main.app')
            ->section('content');
    }
}
