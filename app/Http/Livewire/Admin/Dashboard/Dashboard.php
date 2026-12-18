<?php

namespace App\Http\Livewire\Admin\Dashboard;

use App\Models\Alumnus;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard.dashboard',
            [
                'total' => Alumnus::count(),
                'kuliah' => Alumnus::where('totalkuliah', '1')->count(),
                'kerja' => Alumnus::where('totalkerja', '1')->count(),
                'wirausaha' => Alumnus::where('totalberwirausaha', '1')->count(),
            ]
        )
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
