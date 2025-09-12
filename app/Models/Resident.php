<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\Household;

class Resident extends Model
{
    use HasFactory;
    protected $fillable = [
        'household_id',
        'first_name',
        'last_name',
        'middle_name',
        'gender',
        'birthdate',
        'civil_status',
        'relation_to_head',
        'occupation',
        'education_level',
        'address',
        'email',
        'phone',
        'is_voter',
        'is_pwd',
    ];
    
    public function getAgeAttribute()
    {
        return Carbon::parse($this->birthdate)->age;
    }
    public function household()
    {
        return $this->belongsTo(Household::class, 'household_id');
    }
    public function family()
    {
        return $this->belongsTo(Family::class);
    }
    public function officers()
    {
        return $this->hasMany(Officer::class, 'resident_id','id');
    }
}
