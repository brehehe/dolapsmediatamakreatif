<?php

namespace App\Http\Livewire\Admin\Aboutus;

use App\Models\Member;
use File;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Profilekepengurusan extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;
    public $type, $foto, $deskripsi, $nama, $jabatan, $fotopreview, $data_id;

    public function mount($type)
    {
        $this->type = $type;
        if (is_numeric($this->type)) {
            # code...
            $member = Member::find($this->type);
            $this->nama = $member->nama;
            $this->jabatan = $member->jabatan;
            $this->fotopreview = $member->foto;
            $this->deskripsi = $member->deskripsi;
            $this->data_id = $member->id;
        }
    }

    public function submit()
    {
        $this->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'deskripsi' => 'required',
            'foto' => $this->data_id ? 'nullable|image' : 'required|image',
        ]);

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = Member::find($this->data_id);

        Member::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'nama' => $this->nama,
                'deskripsi' => $this->deskripsi,
                'jabatan' => $this->jabatan,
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
            'message' => "Profile Kepengurussan Telah $message !",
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
        $data = Member::find($id);
        if ($data) {
            File::delete(public_path('storage/' . $data->foto));
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Profie Kepengerusan Telah Dihapus !",
            ]);
        }
        // Detailmenu::where('menu_id', $id)->delete();

    }

    public function clear()
    {
        $this->reset(['nama', 'deskripsi', 'jabatan', 'foto', 'fotopreview']);
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function render()
    {
        return view('livewire.admin.aboutus.profilekepengurusan',
            [
                'member' => Member::search(trim($this->search))->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
