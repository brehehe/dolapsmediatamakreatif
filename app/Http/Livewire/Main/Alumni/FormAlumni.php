<?php

namespace App\Http\Livewire\Main\Alumni;

use App\Models\Alumnus;
use File;
use Livewire\Component;
use Livewire\WithFileUploads;

class FormAlumni extends Component
{
    use WithFileUploads;
    public $nama_lengkap, $foto, $alamat_rumah, $tahun_lulus, $status, $nama_perusahaan, $posisi_perusahaan, $nama_kampus, $jurusan_kampus, $jenjang, $nama_usaha, $skill, $portfolio, $data_id;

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

        if ($this->status == 'b') {
            $this->validate(
                [
                    'nama_perusahaan'   => 'required',
                    'posisi_perusahaan' => 'required',
                ]
            );
        }

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = Alumnus::find($this->data_id);

        if ($this->nama_perusahaan) {
            $cek1 = 1;
        }

        if ($this->nama_kampus) {
            $cek2 = 1;
        }

        if ($this->nama_usaha) {
            $cek3 = 1;
        }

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
                'totalkerja' => $cek1 ?? 0,
                'totalkuliah' => $cek2 ?? 0,
                'totalberwirausaha' => $cek3 ?? 0,
                'nama_perusahaan' => $this->nama_perusahaan,
                'posisi_perusahaan' => $this->posisi_perusahaan,
                'nama_kampus' => $this->nama_kampus,
                'jurusan_kampus' => $this->jurusan_kampus,
                'jenjang' => $this->jenjang,
                'nama_usaha' => $this->nama_usaha,
                'skill' => $this->skill,
                'portfolio' => $this->portfolio,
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
        $this->reset('nama_lengkap','foto','alamat_rumah','tahun_lulus','status','nama_perusahaan','posisi_perusahaan','nama_kampus','jurusan_kampus','jenjang','nama_usaha','skill','portfolio');
    }

    public function render()
    {
        return view('livewire.main.alumni.form-alumni')
            ->extends('layouts.main.app')
            ->section('content');
    }
}
