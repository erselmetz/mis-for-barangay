<?php

namespace App\Livewire\Pages\Certificates;

use Livewire\Component;
use App\Models\Certificate;

class IssuedCertificates extends Component
{
    public $certificate;
    public function render()
    {
        return view('livewire.pages.certificates.issued-certificates',[
            'certificates' => Certificate::all()
        ]);
    }
}
