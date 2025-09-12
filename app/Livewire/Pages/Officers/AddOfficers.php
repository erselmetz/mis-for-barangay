<?php

namespace App\Livewire\Pages\Officers;

use Livewire\Component;
use App\Models\Resident;
use App\Models\Officer;

class AddOfficers extends Component
{
    public $resident_id, $name, $position, $term_start, $term_end, $photo, $contact, $email;
    public $address, $social_media, $bio, $status, $remarks, $slug;
    public $showForm = false;
    public $searchResident = '';
    public $residents = [];
    public $showResidents = false;
    public $active_tab = '';
    
    public function save()
    {
        $this->validate([
            'resident_id' => 'required|exists:residents,id',
            'position' => 'nullable|string',
        ]);

        Officer::create([
            'resident_id' => $this->resident_id,
            'name' => $this->name,
            'position' => $this->position,
            'term_start' => $this->term_start,
            'term_end' => $this->term_end,
            'photo' => $this->photo,
            'contact' => $this->contact,
            'email' => $this->email,
            'address' => $this->address,
            'social_media' => $this->social_media,
            'bio' => $this->bio,
            'status' => $this->status,
            'remarks' => $this->remarks,
            'slug' => $this->slug,
            'created_by' => 'system',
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
        $this->residents = Resident::where('first_name', 'like', '%' . $this->searchResident . '%')
            ->orWhere('last_name', 'like', '%' . $this->searchResident . '%')
            ->limit(10)
            ->get();
    }
    // When a resident is selected
    public function selectResident($id)
    {
        $this->resident_id = $id;
        $resident = Resident::find($id);
        $this->searchResident = $resident->first_name . ' ' . $resident->last_name;

        $this->showResidents = false; // hide list after selection
    }
    public function render()
    {
        return view('livewire.pages.officers.add-officers');
    }
}
