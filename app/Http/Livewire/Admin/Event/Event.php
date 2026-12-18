<?php

namespace App\Http\Livewire\Admin\Event;

use App\Models\Event as ModelsEvent;
use Livewire\Component;
use Livewire\WithPagination;

class Event extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;
    public $judul, $deskripsi, $waktu_mulai, $waktu_selesai, $tanggal, $location, $data_id;

    public function edit($id)
    {
        $event = ModelsEvent::find($id);
        $this->data_id = $event->id;
        $this->waktu_mulai = $event->waktu_mulai;
        $this->waktu_selesai = $event->waktu_selesai;
        $this->tanggal = $event->tanggal;
        $this->judul = $event->judul;
        $this->location = $event->location;
        $this->deskripsi = $event->deskripsi;
    }

    public function delete($id)
    {
        $data = ModelsEvent::find($id);
        if ($data) {
            $data->delete();

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'success',
                'message' => "Event Telah Dihapus !",
            ]);
        }
        // Detailmenu::where('menu_id', $id)->delete();

    }

    public function clear()
    {
        $this->reset(['data_id', 'judul', 'deskripsi', 'waktu_mulai', 'waktu_selesai', 'tanggal', 'location']);
    }

    public function submit()
    {
        $this->validate([
            'judul' => 'required',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'tanggal' => 'required',
            'location' => 'required',
            'deskripsi' => 'required',
        ]);

        ModelsEvent::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'judul' => $this->judul,
                'waktu_mulai' => $this->waktu_mulai,
                'waktu_selesai' => $this->waktu_selesai,
                'tanggal' => $this->tanggal,
                'location' => $this->location,
                'deskripsi' => $this->deskripsi,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Event Telah $message !",
        ]);

        $this->clear();
    }

    public function render()
    {
        return view('livewire.admin.event.event',
            [
                'event' => ModelsEvent::search(trim($this->search))->paginate($this->perPage),
            ])
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
