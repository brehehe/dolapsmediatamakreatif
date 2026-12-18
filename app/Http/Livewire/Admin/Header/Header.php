<?php

namespace App\Http\Livewire\Admin\Header;

use App\Models\Header as ModelsHeader;
use File;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Header extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;
    public $type, $foto, $deskripsi, $text, $fotopreview, $data_id;

    public function mount($type)
    {
        $this->type = $type;
        if (is_numeric($this->type)) {
            # code...
            $member = ModelsHeader::find($this->type);
            $this->text = $member->text;
            $this->fotopreview = $member->foto;
            $this->deskripsi = $member->deskripsi;
            $this->data_id = $member->id;
        }
    }

    public function submit()
    {
        $this->validate([
            'text' => 'required',
            'deskripsi' => 'required',
            'foto' => $this->data_id ? 'nullable|image' : 'required|image',
        ]);

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = ModelsHeader::find($this->data_id);

        ModelsHeader::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'text' => $this->text,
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
            'message' => "Header Telah $message !",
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
        $data = ModelsHeader::find($id);
        if ($data) {
            File::delete(public_path('storage/' . $data->foto));
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Header Telah Dihapus !",
            ]);
        }
        // Detailmenu::where('menu_id', $id)->delete();

    }

    public function clear()
    {
        $this->reset(['text', 'deskripsi', 'foto', 'fotopreview']);
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function render()
    {
        return view('livewire.admin.header.header',
            [
                'header' => ModelsHeader::search(trim($this->search))->paginate($this->perPage),

            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
