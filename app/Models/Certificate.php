<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'issued_to',
        'certificate_type',
        'purpose',
        'issued_by',
        'issued_date',
        'issued_expiration'
    ];
    public function resident()
    {
        return $this->belongsTo(Resident::class,'issued_to','id');
    }
    public function admin()
    {
        return $this->belongsTo(User::class,'issued_by','id');
    }
}
