<?php

namespace App\Livewire\Pages\Certificates;

use Livewire\Component;
use App\Models\Resident;
use App\Models\Certificate;

class AddCertificates extends Component
{
    public $resident; // for a selected resident in searching
    public $showForm = false;
    public $search_resident = '';
    public $residents = []; // for searching 
    public $show_residents = false; // show dropdown when searching
    public $active_tab = ''; // tab
    // form
    public $certificate_type;
    public $purpose;
    public $date_issued;
    public $issued_expiration;
    public function saveIssuedCertificate()
    {
        $this->validate([
            'resident' => 'required',
            'certificate_type' => 'required',
            'purpose' => 'required',
            'date_issued' => 'required|date'
        ]);

        Certificate::create([
            'issued_to' => $this->resident->id,
            'certificate_type' => $this->certificate_type,
            'purpose' => $this->purpose,
            'issued_by' => auth()->id(),
            'issued_date' => $this->date_issued,
            'issued_expiration' => $this->issued_expiration
        ]);

        session()->flash('message', 'Certificate added successfully ✅');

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
        $this->resident = Resident::findOrFail($id);
        $resident = Resident::find($id);
        $this->search_resident = $resident->first_name . ' ' . $resident->last_name;

        $this->show_residents = false; // hide list after selection
    }
    public function render()
    {
        return view('livewire.pages.certificates.add-certificates');
    }
}
