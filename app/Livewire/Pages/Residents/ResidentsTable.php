<?php

namespace App\Livewire\Pages\Residents;

use Livewire\Component;
use App\Models\Resident;
use App\Models\Officer;
use function Livewire\Volt\updating;

class ResidentsTable extends Component
{
    public $first_name, $middle_name, $last_name, $gender, $birthdate;
    public $civil_status, $relation_to_head, $occupation, $education_level;
    public $address, $email, $phone, $is_voter = false, $is_pwd = false;
    public $activeTab = 'list'; // default tab
    public $query = '';
    public $selectedResident_id;
    public $showForm = false;
    protected $listeners = ['switchTab'];

    public function render()
    {
        return view('livewire.pages.residents.residents-table');
    }
    protected $fillable = ['name', 'birthdate', 'address'];

    public function officer()
    {
        return $this->hasOne(Officer::class, 'id');
    }

    //create resident information
    public function save()
    {
        $this->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
        ]);

        Resident::create([
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'gender' => $this->gender,
            'birthdate' => $this->birthdate,
            'civil_status' => $this->civil_status,
            'relation_to_head' => $this->relation_to_head,
            'occupation' => $this->occupation,
            'education_level' => $this->education_level,
            'address' => $this->address,
            'email' => $this->email,
            'phone' => $this->phone,
            'is_voter' => $this->is_voter,
            'is_pwd' => $this->is_pwd,
        ]);

        session()->flash('message', 'Resident created successfully ✅');

        $this->resetExcept('showForm'); // keep modal state
        $this->showForm = false;        // close modal after save

        $this->reset();

        $this->dispatch('residentAdded'); // for refreshing table/listeners
    }
    // switch tab and pass resident_id to detail component
    public function switchTab($tab,$resident_id=null,$query=null)
    {
        $this->activeTab = $tab;
        $this->selectedResident_id = $resident_id;
        $this->searchQuery = $query;
        $this->query = $query;
    }
}
