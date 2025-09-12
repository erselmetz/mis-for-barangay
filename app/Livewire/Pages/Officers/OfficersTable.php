<?php

namespace App\Livewire\Pages\Officers;

use Livewire\Component;

class OfficersTable extends Component
{
    public $active_tab = 'list'; // default tab
    public $selected_officer_id;
    protected $listeners = ['updateVariable'];
    public function updateVariable($tab=null, $officerId=null)
    {
        $this->active_tab = $tab;
        $this->selected_officer_id = $officerId;
    }
    public function render()
    {
        return view('livewire.pages.officers.officers-table');
    }
}
