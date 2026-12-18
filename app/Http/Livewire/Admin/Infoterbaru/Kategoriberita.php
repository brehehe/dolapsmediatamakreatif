<?php

namespace App\Http\Livewire\Admin\Infoterbaru;

use App\Models\CategoryBlog;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Kategoriberita extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;
    public $category, $data_id;

    public function edit($id)
    {
        $category = CategoryBlog::find($id);
        $this->data_id = $category->id;
        $this->category = $category->category;
    }

    public function clear()
    {
        $this->reset(['data_id', 'category']);
    }

    public function submit()
    {
        $this->validate([
            'category' => 'required',
        ]);

        CategoryBlog::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'category'  => $this->category,
                'slug'      => Str::slug($this->category),
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Kategori Berita Telah $message !",
        ]);

        $this->clear();
    }

    public function render()
    {
        return view('livewire.admin.infoterbaru.kategoriberita',
            [
                'category_blog' => CategoryBlog::search(trim($this->search))->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
