<?php

namespace App\Livewire\Pages\Officers;

use Livewire\Component;
use App\Models\Officer;

class EditOfficer extends Component
{
    public $position, $term_start, $term_end;
    public $status, $remarks;
    public $selected_officer_id, $officer;
    public $showForm = false;
    public function mount($selected_officer_id)
    {
        $officer = Officer::findOrFail($selected_officer_id);
        $this->officer = $officer; // make sure you pass officer_id to the component
        $this->position = $officer->position;
        $this->term_start = $officer->term_start;
        $this->term_end = $officer->term_end;
        $this->status = $officer->status;
        $this->remarks = $officer->remarks;

    }
    public function saveEditedOfficer()
    {
        $this->officer->update([
            'position' => $this->position,
            'term_start' => $this->term_start,
            'term_end' => $this->term_end,
            'status' => $this->status,
            'remarks' => $this->remarks,
            'updated_by' => auth()->id(), // track who updated
        ]);

        session()->flash('message', 'Officer updated successfully ✅');
        $this->dispatch('updateVariable', tab:'list');
    }
    public function render()
    {
        return view('livewire.pages.officers.edit-officer');
    }
}
