<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HadithCard extends Model
{
    protected $table = 'hadith_cards';

    protected $fillable = ['hadith_title', 'collection', 'grade_name', 'studied_on', 'number_ref', 'memorized', 'lesson'];

    protected $casts = ['studied_on' => 'date', 'memorized' => 'boolean'];
}
