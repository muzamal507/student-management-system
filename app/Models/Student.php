<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'student_name',
        'father_name',
        'roll_number',
        'email',
        'phone_number',
        'registration_number',
        'class_name',
        'status',
        'address',
        'gender',
        'date_of_birth',
        'admission_date',
        'profile_image'
    ];
}
