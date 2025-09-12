<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Household extends Model
{
    use HasFactory;
    //
    public function residents()
    {
        return $this->hasMany(Resident::class, 'household_no');
    }
    public function head()
    {
        return $this->belongsTo(Resident::class, 'head_id');
    }
    public function families()
    {
        return $this->hasMany(Family::class, 'household_no');
    }
    
}
