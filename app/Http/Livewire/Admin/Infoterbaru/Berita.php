<?php

namespace App\Http\Livewire\Admin\Infoterbaru;

use App\Models\Blog;
use App\Models\CategoryBlog;
use File;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Berita extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;
    public $type, $foto, $deskripsi, $judul, $categoryblog_id, $fotopreview, $data_id;

    public function mount($type)
    {
        $this->type = $type;
        if (is_numeric($this->type)) {
            $blogs = Blog::find($this->type);
            $this->judul = $blogs->judul;
            $this->categoryblog_id = $blogs->categoryblog_id;
            $this->fotopreview = $blogs->foto;
            $this->deskripsi = $blogs->deskripsi;
            $this->data_id = $blogs->id;
        }
    }

    public function modal($id)
    {
        $blogs = Blog::find($id);
        $this->judul = $blogs->judul;
        $this->categoryblog_id = $blogs->categoryblog_id;
        $this->fotopreview = $blogs->foto;
        $this->deskripsi = $blogs->deskripsi;
        $this->data_id = $blogs->id;
    }

    public function submit()
    {
        $this->validate([
            'judul' => 'required',
            'categoryblog_id' => 'required',
            'deskripsi' => 'required',
            'foto' => $this->data_id ? 'nullable|image' : 'required|image',
        ]);

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = Blog::find($this->data_id);

        Blog::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'judul' => $this->judul,
                'slug' => Str::slug($this->judul),
                'deskripsi' => $this->deskripsi,
                'categoryblog_id' => $this->categoryblog_id,
                'foto' => $this->foto != null ? $filepath : ($get_old != null ? $get_old->foto : null),
            ]
        );

        if ($this->foto) {
            if ($get_old != null) {
                File::delete(public_path('storage/' . $get_old->foto));
            }
        }

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Berita Telah $message !",
        ]);

        if ($this->type == 'tambah') {

            $this->clear();
            $this->changemount('data');
        } elseif ($this->type == $this->data_id) {

            $this->clear();
            $this->changemount($this->type);
        }
    }

    public function delete($id)
    {
        $data = Blog::find($id);
        if ($data) {
            File::delete(public_path('storage/' . $data->foto));
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Berita Telah Dihapus !",
            ]);
        }
        // Detailmenu::where('menu_id', $id)->delete();

    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function clear()
    {
        $this->reset(['judul', 'deskripsi', 'categoryblog_id', 'foto', 'fotopreview']);
    }

    public function render()
    {
        return view('livewire.admin.infoterbaru.berita',
            [
                'blog' => Blog::search(trim($this->search))->paginate($this->perPage),
                'categoryblog' => CategoryBlog::get(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
