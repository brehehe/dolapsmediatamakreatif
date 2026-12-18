<?php

namespace App\Http\Livewire\Main\Berita;

use App\Models\Blog;
use App\Models\CategoryBlog;
use Livewire\Component;

class Baca extends Component
{
    public $slug, $judul, $category_id, $judul_id;

    public function mount($slug, $judul)
    {
        $this->slug = $slug;
        $this->judul = $judul;
        $category = CategoryBlog::where('slug', $this->slug)->first();
        $this->category_id = $category->id;
        $judul = Blog::where('slug', $this->judul)->first();
        $this->judul_id = $judul->id;
    }

    public function render()
    {
        return view('livewire.main.berita.baca',
            [
                'get'   => CategoryBlog::where('slug', $this->slug)->first(),
                'blog'  => Blog::where('slug', $this->judul)->first(),
                'blogs'  => Blog::where('categoryblog_id', $this->category_id)->offset(0)->limit(3)->get(),
            ]
        )
        ->extends('layouts.main.app')
        ->section('content');
    }
}
