<?php

namespace App\Http\Livewire\Admin\Kontak;

use App\Models\Contact;
use Livewire\Component;
use Livewire\WithPagination;

class Hubin extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;

    public function render()
    {
        return view('livewire.admin.kontak.hubin',
            [
                'contact' => Contact::search(trim($this->search))->paginate($this->perPage),
            ]
        )
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
