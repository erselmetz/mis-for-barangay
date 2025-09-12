<?php

namespace App\Livewire\Pages\Dashboard;

use Livewire\Component;
use App\Models\Officer;
use App\Models\Resident;
use App\Models\Household;
use App\Models\Family;

class DashboardStats extends Component
{
    public function render()
    {
        return view('livewire.pages.dashboard.dashboard-stats', [
            'totalPopulation' => Resident::count(),
            'maleCount' => Resident::where('gender', 'male')->count(),
            'femaleCount' => Resident::where('gender', 'female')->count(),
            'householdCount' => Household::count(),
            'familyCount' => Family::count(),
            'avgHouseholdSize' => Household::withCount('residents')->get()->avg('residents_count'),
            'pwdCount' => Resident::where('is_pwd', true)->count(),
            'seniorCount' => Resident::whereDate('birthdate', '<=', now()->subYears(60))->count(),
            // 'fourPsCount' => Resident::where('fourPs', true)->count(),
            'voter_registered_count' => Resident::where('is_voter', true)->count(),
            'voter_unregistered_count' => Resident::where('is_voter',false)->count(),
        ]);


    }
}