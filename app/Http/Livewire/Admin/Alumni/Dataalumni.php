<?php

namespace App\Http\Livewire\Admin\Alumni;

use App\Models\Alumnus;
use Livewire\Component;
use Livewire\WithPagination;
use File;

class Dataalumni extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $search, $perPage = 10;

    public function delete($id)
    {
        $data = Alumnus::find($id);
        if ($data) {
            File::delete(public_path('storage/' . $data->foto));
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Data ALumni Telah Dihapus !",
            ]);
        }
        // Detailmenu::where('menu_id', $id)->delete();

    }

    public function render()
    {
        return view('livewire.admin.alumni.dataalumni',
            [
                'alumni' => Alumnus::search(trim($this->search))->paginate($this->perPage),
            ]
        )
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
