<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyRetailRecord extends Model
{
    protected $table = 'b0062_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'floor_note', 'due_on', 'renewal_on'];

    protected $casts = ['due_on' => 'date', 'renewal_on' => 'date'];
}
