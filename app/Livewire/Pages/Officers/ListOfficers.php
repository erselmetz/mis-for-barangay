<?php

namespace App\Livewire\Pages\Officers;

use Livewire\Component;
use App\Models\Officer;

class ListOfficers extends Component
{
    public function __construct()
    {
        
    }
    public function edit_officers_details($selected_officer_id)
    {
        $this->dispatch('updateVariable',tab: 'edit_officers_details', officerId: $selected_officer_id);
    }
    public function render()
    {
        return view('livewire.pages.officers.list-officers', [
            'officers' => Officer::where('status', 'active')->with('resident')->get()
        ]);
    }
}
