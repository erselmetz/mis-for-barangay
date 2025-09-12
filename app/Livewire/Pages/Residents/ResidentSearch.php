<?php

namespace App\Livewire\Pages\Residents;

use Livewire\Component;

class ResidentSearch extends Component
{
    public $query = '';
    public $residents = [];
    public function mount($query = null)
    {
        $this->query = $query;
        if ($this->query != '' || $this->query != null) {
            $this->search();
        }
    }

    // Run only when clicking search
    public function search()
    {
        // direct send to resident-list
        $this->dispatch('updateResidents', query: $this->query)->to(ResidentList::class);
    }

    public function render()
    {
        return view('livewire.pages.residents.resident-search');
    }
}
