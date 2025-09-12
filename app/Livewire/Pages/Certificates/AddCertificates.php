<?php

namespace App\Livewire\Pages\Certificates;

use Livewire\Component;
use App\Models\Resident;
use App\Models\Officer;

class AddCertificates extends Component
{
    public $resident_id, $name, $position, $term_start, $term_end, $photo, $contact, $email;
    public $address, $social_media, $bio, $status, $remarks, $slug;
    public $showForm = false;
    public $search_resident = '';
    public $residents = [];
    public $show_residents = false;
    public $active_tab = '';
    //
    public $certificate_type;
    public $purpose;
    public $date_issued;
    public function save()
    {
        $this->validate([
            'resident_id' => 'required|exists:residents,id',
            'position' => 'nullable|string',
        ]);

        session()->flash('message', 'Officer added successfully ✅');

        $this->resetExcept('showForm');
        $this->showForm = false;

        $this->dispatch('officerAdded');
    }
    protected $fillable = ['position', 'id'];
    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }


    // Update results whenever the user types
    public function updatedSearchResident()
    {
        $this->residents = Resident::where('first_name', 'like', '%' . $this->search_resident . '%')
            ->orWhere('last_name', 'like', '%' . $this->search_resident . '%')
            ->limit(10)
            ->get();
    }
    // When a resident is selected
    public function select_resident($id)
    {
        $this->resident_id = $id;
        $resident = Resident::find($id);
        $this->search_resident = $resident->first_name . ' ' . $resident->last_name;

        $this->show_residents = false; // hide list after selection
    }
    public function render()
    {
        return view('livewire.pages.certificates.add-certificates');
    }
}
