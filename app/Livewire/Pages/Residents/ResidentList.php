<?php

namespace App\Livewire\Pages\Residents;

use Livewire\Component;
use App\Models\Resident;

class ResidentList extends Component
{
    public $query = '';
    public $residents = [];
    public $selectedResident;
    public function mount($query)
    {
        $this->query = $query;
    }
    protected $listeners = ['updateResidents' => 'onUpdateResidents'];

    public function onUpdateResidents($query)
    {
        $this->query = $query;
        $this->residents = Resident::query()
            ->where('first_name', 'like', '%' . $query . '%')
            ->orWhere('last_name', 'like', '%' . $query . '%')
            ->orWhereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$query}%"])
            ->limit(100)
            ->get();
    }
    public function viewDetails($query = null, $id = null)
    {
        $this->dispatch('switchTab', tab: 'details', query: $query, resident_id: $id);
    }
    public function render()
    {
        if(empty($this->residents) || $this->residents == null){
            $this->residents = Resident::inRandomOrder()->limit(100)->get();
        }

        return view('livewire.pages.residents.resident-list', [
            'residents' => $this->residents,
            'query' => $this->query
        ]);
    }
}
