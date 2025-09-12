<?php

namespace App\Livewire\Pages\Certificates;

use Livewire\Component;

class Table extends Component
{
    public $active_tab = 'form';// default certificates tab
    public function render()
    {
        return view('livewire.pages.certificates.table');
    }
}
