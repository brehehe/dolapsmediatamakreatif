<?php

namespace App\Http\Livewire\Main\Alumni;

use App\Models\Alumnus;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class StatistikDataAlumni extends Component
{
    public function render()
    {
        return view('livewire.main.alumni.statistik-data-alumni'
            ,
            [
                'alumni' => Alumnus::select('tahun_lulus', DB::raw('count(tahun_lulus) as total'))
                ->groupBy('tahun_lulus')
                ->get()
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}
