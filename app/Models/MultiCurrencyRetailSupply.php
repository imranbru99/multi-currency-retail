<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyRetailSupply extends Model
{
    protected $table = 'b0062_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'next_delivery', 'min_order', 'quality_ok', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
