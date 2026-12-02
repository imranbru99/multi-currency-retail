<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyRetailCash extends Model
{
    protected $table = 'b0062_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'paid_amount', 'late_fee', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
