<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencySalonDiary extends Model
{
    protected $table = 'b0721_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'diary_note', 'happened_on', 'entry_body', 'severity'];

    protected $casts = ['happened_on' => 'date'];
}
