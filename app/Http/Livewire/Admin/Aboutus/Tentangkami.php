<?php

namespace App\Http\Livewire\Admin\Aboutus;

use App\Models\AboutUs;
use Livewire\Component;
use Livewire\WithFileUploads;
use File;

class Tentangkami extends Component
{
    use WithFileUploads;
    public $text, $image, $type, $imagepreview, $deskripsi;

    public function mount()
    {
        $aboutus = AboutUs::find(1);
        if ($aboutus) {
            $this->text             = $aboutus->text;
            $this->imagepreview     = $aboutus->image;
            $this->deskripsi        = $aboutus->deskripsi;
            $this->type             = $aboutus->id;
        }
    }

    public function submit()
    {
        $this->validate([
            'text' => 'required',
            'deskripsi' => 'required',
            'image' => 'nullable|image',
        ]);

        if ($this->image) {
            $filepath = $this->image->store('upload');
        }

        $get_old = AboutUs::find($this->type);

        AboutUs::updateOrCreate(
            [
                'id'            => $this->type,
            ],
            [
                'text'          => $this->text,
                'deskripsi'     => $this->deskripsi,
                'image'         => $this->image != null ? $filepath : ($get_old != null ? $get_old->image : null),
            ]
        );

        if ($this->image) {
            if ($get_old != null) {
                File::delete(public_path('storage/' . $get_old->image));
            }
        }

        $message = $this->type ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Tentang Kami Telah $message !",
        ]);
    }

    public function render()
    {
        return view('livewire.admin.aboutus.tentangkami')
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
