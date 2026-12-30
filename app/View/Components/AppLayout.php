<?php

namespace App\View\Components;

use Illuminate\View\Component;

class AppLayout extends Component
{
    public function __construct(public string $titre = 'Contact Service') {}

    public function render()
    {
        return view('layouts.app');
    }
}
