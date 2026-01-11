<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPost extends Model
{
    //
    protected $fillable = ['name', 'id', 'gender','enroll_date','major','date_of_birth'];

}
