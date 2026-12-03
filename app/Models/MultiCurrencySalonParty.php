<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencySalonParty extends Model
{
    protected $table = 'b0721_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'money_amount', 'window_end', 'approved_flag'];

    protected $casts = ['opened_on' => 'date', 'money_amount' => 'decimal:2', 'window_end' => 'datetime', 'approved_flag' => 'boolean'];
}
