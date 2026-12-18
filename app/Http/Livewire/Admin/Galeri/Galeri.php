<?php

namespace App\Http\Livewire\Admin\Galeri;

use App\Models\CategoryGallery;
use App\Models\Gallery;
use File;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Galeri extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;
    public $categorygallery_id, $data_id, $foto, $fotopreview, $type;

    public function mount($type)
    {
        $this->type = $type;
        if (is_numeric($type)) {
            $category = Gallery::find($type);
            $this->data_id = $category->id;
            $this->fotopreview = $category->foto;
            $this->categorygallery_id = $category->categorygallery_id;
        }
    }

    public function clear()
    {
        $this->reset(['data_id', 'categorygallery_id', 'foto', 'fotopreview']);
    }

    public function submit()
    {
        $this->validate([
            'categorygallery_id' => 'required',
            'foto' => $this->data_id ? 'nullable|image' : 'required|image',
        ]);

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = Gallery::find($this->data_id);

        Gallery::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'categorygallery_id' => $this->categorygallery_id,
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
            'message' => "Galeri Telah $message !",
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
        $data = Gallery::find($id);
        if ($data) {
            File::delete(public_path('storage/' . $data->foto));
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Galeri Telah Dihapus !",
            ]);
        }
        // Detailmenu::where('menu_id', $id)->delete();

    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function render()
    {
        return view('livewire.admin.galeri.galeri',
            [
                'galeri' => Gallery::search(trim($this->search))->paginate($this->perPage),
                'categoryblog' => CategoryGallery::get(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
