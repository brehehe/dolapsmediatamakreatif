<?php

namespace App\Http\Livewire\Admin\Karir;

use App\Models\JobVacancy;
use File;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Lowongankerja extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;
    public $type, $foto, $deskripsi, $judul, $fotopreview, $data_id;

    public function mount($type)
    {
        $this->type = $type;
        if (is_numeric($this->type)) {
            $blogs = JobVacancy::find($this->type);
            $this->judul = $blogs->judul;
            $this->fotopreview = $blogs->foto;
            $this->deskripsi = $blogs->deskripsi;
            $this->data_id = $blogs->id;
        }
    }

    public function submit()
    {
        $this->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'foto' => $this->data_id ? 'nullable|image' : 'required|image',
        ]);

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = JobVacancy::find($this->data_id);

        JobVacancy::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'judul' => $this->judul,
                'deskripsi' => $this->deskripsi,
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
            'message' => "Lowongan Kerja Telah $message !",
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
        $data = JobVacancy::find($id);
        if ($data) {
            File::delete(public_path('storage/' . $data->foto));
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Lowongan Kerja Telah Dihapus !",
            ]);
        }
        // Detailmenu::where('menu_id', $id)->delete();

    }

    public function clear()
    {
        $this->reset(['judul', 'deskripsi', 'foto', 'fotopreview']);
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function render()
    {
        return view('livewire.admin.karir.lowongankerja',
            [
                'job' => JobVacancy::search(trim($this->search))->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
