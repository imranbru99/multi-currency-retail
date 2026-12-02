<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyRetailCrew extends Model
{
    protected $table = 'b0062_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hired_on', 'active_crew', 'skill_name', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
