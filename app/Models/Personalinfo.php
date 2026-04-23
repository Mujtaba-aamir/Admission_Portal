<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personalinfo extends Model
{
    protected $fillable = [
        'name',
        'father_name',
        'dob',
        'gender',
        'nationality',
        'age',
        'contact',
        'mobile',
        'email',
        'current_address',
        'permanent_address',
        'cnic',
        'program',
        'category',
        'timing',
        'clg',
        'board',
        'roll',
        'passing_year',
        'total_marks',
        'obtained_marks',
    ];
}
