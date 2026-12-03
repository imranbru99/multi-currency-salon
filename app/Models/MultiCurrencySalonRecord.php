<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencySalonRecord extends Model
{
    protected $table = 'b0721_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'priority_band', 'external_ref', 'condition_note'];

    protected $casts = ['retail_added' => 'boolean'];
}
