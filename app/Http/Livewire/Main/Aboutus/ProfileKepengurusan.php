<?php

namespace App\Http\Livewire\Main\Aboutus;

use App\Models\Member;
use Livewire\Component;

class ProfileKepengurusan extends Component
{
    public function render()
    {
        return view('livewire.main.aboutus.profile-kepengurusan',
            [
                'member' => Member::get()
            ]
        )
        ->extends('layouts.main.app')
        ->section('content');
    }
}
