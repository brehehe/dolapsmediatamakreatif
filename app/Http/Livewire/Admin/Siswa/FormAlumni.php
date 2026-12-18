<?php

namespace App\Http\Livewire\Admin\Siswa;

use App\Models\Alumnus;
use Livewire\Component;
use Livewire\WithFileUploads;
use File;
use Illuminate\Support\Facades\Auth;

class FormAlumni extends Component
{
    use WithFileUploads;
    public $nama_lengkap, $foto, $alamat_rumah, $tahun_lulus, $status, $nama_perusahaan, $posisi_perusahaan, $nama_kampus, $jurusan_kampus, $jenjang, $nama_usaha, $skill, $deskripsi, $data_id, $user_id, $fotopreview;

    public function mount()
    {
        $cek = Alumnus::where('user_id', Auth::user()->id)->first();
        if ($cek) {
            $this->nama_lengkap = $cek->nama_lengkap;
            $this->fotopreview = $cek->foto;
            $this->alamat_rumah = $cek->alamat_rumah;
            $this->tahun_lulus = $cek->tahun_lulus;
            $this->posisi_perusahaan = $cek->posisi_perusahaan;
            $this->nama_kampus = $cek->nama_kampus;
            $this->jurusan_kampus = $cek->jurusan_kampus;
            $this->jenjang = $cek->jenjang;
            $this->nama_usaha = $cek->nama_usaha;
            $this->skill = $cek->skill;
            $this->deskripsi = $cek->portfolio;
        }
    }

    public function submit()
    {
        $this->validate(
            [
                'nama_lengkap' => 'required',
                'foto' => 'required|image',
                'alamat_rumah' => 'required',
                'tahun_lulus' => 'required',
                'status' => 'required',
            ]
        );

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = Alumnus::find($this->data_id);

        Alumnus::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'nama_lengkap' => $this->nama_lengkap,
                'foto' => $this->foto != null ? $filepath : ($get_old != null ? $get_old->foto : null),
                'alamat_rumah' => $this->alamat_rumah,
                'tahun_lulus' => $this->tahun_lulus,
                'status' => $this->status,
                'nama_perusahaan' => $this->nama_perusahaan,
                'posisi_perusahaan' => $this->posisi_perusahaan,
                'nama_kampus' => $this->nama_kampus,
                'jurusan_kampus' => $this->jurusan_kampus,
                'jenjang' => $this->jenjang,
                'nama_usaha' => $this->nama_usaha,
                'skill' => $this->skill,
                'portfolio' => $this->deskripsi,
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
            'message' => "Input Berhasil !",
        ]);

        $this->clear();
    }

    public function clear()
    {
        $this->reset('nama_lengkap', 'foto', 'alamat_rumah', 'tahun_lulus', 'status', 'nama_perusahaan', 'posisi_perusahaan', 'nama_kampus', 'jurusan_kampus', 'jenjang', 'nama_usaha', 'skill', 'deskripsi');
    }

    public function render()
    {
        return view('livewire.admin.siswa.form-alumni')
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
