<?php

namespace App\Http\Livewire\Admin\Configuration;

use App\Models\Configuration as ModelsConfiguration;
use Livewire\Component;
use Livewire\WithFileUploads;
use File;

class Configuration extends Component
{
    use WithFileUploads;
    public $foto_header, $foto_footer, $deskripsi, $no_telp, $email, $domain, $alamat;
    public $foto_headerpreview, $foto_footerpreview;
    public $data_id, $type;

    public function mount()
    {
        $aboutus = ModelsConfiguration::find(1);
        if ($aboutus) {
            $this->data_id = $aboutus->id;
            $this->foto_headerpreview = $aboutus->foto_header;
            $this->foto_footerpreview = $aboutus->foto_footer;
            $this->deskripsi = $aboutus->deskripsi;
            $this->no_telp = $aboutus->no_telp;
            $this->email = $aboutus->email;
            $this->domain = $aboutus->domain;
            $this->alamat = $aboutus->alamat;
            $this->type = $aboutus->id;
        }
    }

    public function submit()
    {
        $this->validate(
            [
                'foto_header' => $this->data_id ? 'nullable|image' : 'required|image',
                'foto_footer' => $this->data_id ? 'nullable|image' : 'required|image',
                'deskripsi' => 'required',
                'no_telp' => 'required|numeric',
                'email' => 'required|email',
                'domain' => 'required',
                'alamat' => 'required',
            ]
        );

        if ($this->foto_header) {
            $filepath = $this->foto_header->store('upload');
        }

        if ($this->foto_footer) {
            $filepath1 = $this->foto_footer->store('upload');
        }

        $get_old = ModelsConfiguration::find($this->type);

        ModelsConfiguration::updateOrCreate(
            [
                'id' => $this->type,
            ],
            [
                'no_telp' => $this->no_telp,
                'deskripsi' => $this->deskripsi,
                'foto_header' => $this->foto_header != null ? $filepath : ($get_old != null ? $get_old->foto_header : null),
                'foto_footer' => $this->foto_footer != null ? $filepath1 : ($get_old != null ? $get_old->foto_footer : null),
                'email' => $this->email,
                'domain' => $this->domain,
                'alamat' => $this->alamat,
            ]
        );

        if ($this->foto_header) {
            if ($get_old != null) {
                File::delete(public_path('storage/' . $get_old->foto_header));
            }
        }

        if ($this->foto_footer) {
            if ($get_old != null) {
                File::delete(public_path('storage/' . $get_old->foto_footer));
            }
        }

        $message = $this->type ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Configuration Telah $message !",
        ]);
    }

    public function render()
    {
        return view('livewire.admin.configuration.configuration')
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
