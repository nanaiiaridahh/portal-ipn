<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'degree',
        'accreditation',
        'description',
        'image_path',
    ];
}
