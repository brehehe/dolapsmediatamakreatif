<?php

namespace App\Http\Livewire\Main\Components;

use App\Models\Blog;
use App\Models\Configuration;
use Livewire\Component;

class Footer extends Component
{
    public function render()
    {
        return view('livewire.main.components.footer',
            [
                'blog' => Blog::offset(0)->limit(3)->get(),
                'config' => Configuration::first(),
            ]
        );
    }
}
