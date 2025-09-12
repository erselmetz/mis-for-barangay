<?php

namespace App\Livewire\Pages\Residents;

use Livewire\Component;
use App\Models\Resident;
class ResidentEdit extends Component
{
    public $resident_id, $first_name, $middle_name, $last_name, $gender, $birthdate, 
           $civil_status, $relation_to_head, $occupation, $education_level, 
           $address, $email, $phone, $is_voter, $is_pwd;
    public function mount($resident_id)
    {
        $resident = Resident::findOrFail($resident_id);
        $this->resident_id = $resident->id;
        $this->first_name = $resident->first_name;
        $this->middle_name = $resident->middle_name;
        $this->last_name = $resident->last_name;
        $this->gender = $resident->gender;
        $this->birthdate = $resident->birthdate;
        $this->civil_status = $resident->civil_status;
        $this->relation_to_head = $resident->relation_to_head;
        $this->occupation = $resident->occupation;
        $this->education_level = $resident->education_level;
        $this->address = $resident->address;
        $this->email = $resident->email;
        $this->phone = $resident->phone;
        $this->is_voter = $resident->is_voter;
        $this->is_pwd = $resident->is_pwd;
    }
    public function update()
    {
        $resident = Resident::findOrFail($this->resident_id);

        $resident->update([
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

        session()->flash('message', 'Resident updated successfully.');
        $this->dispatch('switchTab', tab:'details', resident_id:$resident->id);
    }
    public function render()
    {
        return view('livewire.pages.residents.resident-edit');
    }
}
