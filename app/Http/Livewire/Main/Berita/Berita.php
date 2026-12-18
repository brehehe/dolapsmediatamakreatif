<?php

namespace App\Http\Livewire\Main\Berita;

use App\Models\Blog;
use App\Models\CategoryBlog;
use Livewire\Component;
use Livewire\WithPagination;

class Berita extends Component
{
    use WithPagination;
    protected $paginationTheme = 'main';
    public $type, $category_id;

    public function mount($type)
    {
        $this->type = $type;
        $category = CategoryBlog::where('slug', $this->type)->first();
        $this->category_id = $category->id;
    }

    public function render()
    {
        return view('livewire.main.berita.berita',
            [
                'get'   => CategoryBlog::where('slug', $this->type)->first(),
                'blog'  => Blog::where('categoryblog_id', $this->category_id)->paginate(9),
            ]
        )
        ->extends('layouts.main.app')
        ->section('content');
    }
}
