<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
protected $fillable = [
    'name',
    'class',
    'section',
    'subject',
    'date',
    'max_grade',
    'is_published',
];
}
