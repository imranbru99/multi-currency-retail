<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyRetailParty extends Model
{
    protected $table = 'b0062_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'credit_ok', 'opened_on'];

    protected $casts = ['last_visit_on' => 'date', 'credit_ok' => 'boolean', 'opened_on' => 'date'];
}
