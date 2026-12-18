<?php

namespace App\Http\Livewire\Admin\Question;

use App\Models\Question as ModelsQuestion;
use Livewire\Component;
use Livewire\WithPagination;

class Question extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;
    public $judul, $deskripsi, $data_id;

    public function edit($id)
    {
        $category = ModelsQuestion::find($id);
        $this->data_id = $category->id;
        $this->category = $category->category;
        $this->deskripsi = $category->deskripsi;
    }

    public function delete($id)
    {
        $data = ModelsQuestion::find($id);
        if ($data) {
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Question Telah Dihapus !",
            ]);
        }
        // Detailmenu::where('menu_id', $id)->delete();

    }

    public function clear()
    {
        $this->reset(['data_id', 'judul', 'deskripsi']);
    }

    public function submit()
    {
        $this->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
        ]);

        ModelsQuestion::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'judul' => $this->judul,
                'deskripsi' => $this->deskripsi,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Question Telah $message !",
        ]);

        $this->clear();
    }

    public function render()
    {
        return view('livewire.admin.question.question',
            [
                'question' => ModelsQuestion::search(trim($this->search))->paginate($this->perPage),
            ])
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
