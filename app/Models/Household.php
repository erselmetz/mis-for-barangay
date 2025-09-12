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
        return $this->hasMany(Resident::class, 'household_no','household_no');
    }
    public function head()
    {
        return $this->belongsTo(Resident::class, 'id','head_id');
    }
    
}
