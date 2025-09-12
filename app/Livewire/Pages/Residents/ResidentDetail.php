<?php

namespace App\Livewire\Pages\Residents;

use Hash;
use Livewire\Component;
use App\Models\Resident;
class ResidentDetail extends Component
{
    public $query = '';
    public $resident_info;
    public $password;
    public function mount($query, $resident_id)
    {
        $resident = Resident::find($resident_id);
        $this->resident_info = $resident;
        $this->query = $query;
    }
    public function deleteResident()
    {
        if (Hash::check($this->password, auth()->user()->password)) {
            Resident::find($this->resident_info->id)->delete();

            session()->flash('message', 'Resident deleted successfully.');

            $this->dispatch('close-modal', 'delete-resident');

            return redirect('/residents');
        }
        return false;
    }
    public function render()
    {
        return view('livewire.pages.residents.resident-detail', [
            'resident' => $this->resident_info,
        ]);
    }
}
