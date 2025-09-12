<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Officer extends Model
{
    protected $fillable = [
        'resident_id',
        'name',
        'position',
        'term_start',
        'term_end',
        'photo',
        'contact',
        'email',
        'address',
        'social_media',
        'bio',
        'status',
        'remarks',
        'slug',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    public function resident()
    {
        return $this->belongsTo(Resident::class, 'resident_id','id');
    }
}
