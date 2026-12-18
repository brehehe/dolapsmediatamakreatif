<?php

namespace App\Http\Livewire\Main\Components;

use App\Models\CategoryBlog;
use App\Models\Configuration;
use Livewire\Component;

class Header extends Component
{
    public function render()
    {
        return view('livewire.main.components.header',
        [
            'categoryblog'  => CategoryBlog::get(),
            'config'        => Configuration::first()
        ]
    );
    }
}
