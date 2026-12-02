<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HebrewLesson extends Model
{
    protected $table = 'hebrew_lessons';

    protected $fillable = ['lesson_title', 'focus_text', 'taught_on', 'homework', 'level', 'ready', 'note'];

    protected $casts = ['taught_on' => 'date', 'ready' => 'boolean'];
}
