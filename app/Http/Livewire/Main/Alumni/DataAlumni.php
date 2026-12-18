<?php

namespace App\Http\Livewire\Main\Alumni;

use App\Models\Alumnus;
use Livewire\Component;
use Livewire\WithPagination;

class DataAlumni extends Component
{
    use WithPagination;
    protected $paginationTheme = 'main', $queryString = ['search' => ['except' => '']];
    public $tahun_angkatan,$search,$data_id, $modal;

    public function modal($id)
    {
        $this->data_id  = $id;
        $this->modal    = Alumnus::find($this->data_id);
    }

    public function render()
    {
        return view('livewire.main.alumni.data-alumni',
            [
                'alumni' => Alumnus::when($this->tahun_angkatan, function ($query) {
                    $query->where('tahun_lulus', $this->tahun_angkatan);
                })->search(trim($this->search))->paginate(9)
            ]
        )
        ->extends('layouts.main.app')
        ->section('content');
    }
}
