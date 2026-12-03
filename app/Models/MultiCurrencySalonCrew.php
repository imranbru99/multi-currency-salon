<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencySalonCrew extends Model
{
    protected $table = 'b0721_crew';

    protected $fillable = ['role_title', 'hired_on', 'hours_week', 'badge_code', 'emergency_name', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
