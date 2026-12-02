<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SunnahAct extends Model
{
    protected $table = 'sunnah_acts';

    protected $fillable = ['sunnah_name', 'acted_on', 'kept', 'hadith_ref', 'streak', 'time_of_day', 'note'];

    protected $casts = ['acted_on' => 'date', 'kept' => 'boolean'];
}
