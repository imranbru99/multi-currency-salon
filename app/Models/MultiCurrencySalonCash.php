<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencySalonCash extends Model
{
    protected $table = 'b0721_cash';

    protected $fillable = ['payer_name', 'net_amount', 'money_state', 'chase_on', 'currency_code', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date'];
}
