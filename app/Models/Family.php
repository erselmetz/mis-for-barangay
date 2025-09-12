<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Family extends Model
{
    public function household()
    {
        return $this->belongsTo(Household::class);
    }

    public function residents()
    {
        return $this->hasMany(Resident::class,);
    }

    public function head()
    {
        return $this->belongsTo(Resident::class, 'head_id');
    }
}
