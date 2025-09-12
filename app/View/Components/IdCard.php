<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class IdCard extends Component
{
    public $firstname;
    public $middlename;
    public $lastname;
    public $gender;
    public $birthdate;
    public $civilStatus;
    public $relationToHead;
    public $occupation;
    public $education;
    public $address;
    public $phone;
    public $email;
    public $photo;
    public $isVoter;
    public $isPwd;
    /**
     * Create a new component instance.
     */
    public function __construct($firstname,
        $middlename = null,
        $lastname,
        $gender,
        $birthdate,
        $civilStatus,
        $relationToHead,
        $occupation,
        $education,
        $address,
        $phone = null,
        $email = null,
        $photo = null,
        $isVoter = false,
        $isPwd = false)
    {
        $this->firstname = $firstname;
        $this->middlename = $middlename;
        $this->lastname = $lastname;
        $this->gender = $gender;
        $this->birthdate = $birthdate;
        $this->civilStatus = $civilStatus;
        $this->relationToHead = $relationToHead;
        $this->occupation = $occupation;
        $this->education = $education;
        $this->address = $address;
        $this->phone = $phone;
        $this->email = $email;
        $this->photo = $photo;
        $this->isVoter = $isVoter;
        $this->isPwd = $isPwd;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.id-card');
    }
}
