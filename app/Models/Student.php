<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
    'name',
    'email',
    'password',
    'profile_picture',
    'phone',
    'address',
    'gender',
    'date_of_birth',
    'class',
    'section',
    'student_number',
];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function todayAttendance()
{
    return $this->hasOne(Attendance::class)
        ->whereDate('date', today());
}
}
