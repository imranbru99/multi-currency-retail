<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyRetailDiary extends Model
{
    protected $table = 'b0062_diary';

    protected $fillable = ['entry_title', 'happened_at', 'witness_name', 'minutes_spent', 'cost_impact', 'next_step'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
