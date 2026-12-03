<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencySalonSupply extends Model
{
    protected $table = 'b0721_supply';

    protected $fillable = ['item_name', 'next_delivery', 'preferred', 'contact_name', 'min_order', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
