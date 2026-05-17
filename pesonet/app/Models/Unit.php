<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    protected $primaryKey = 'terminal_number';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'terminal_number',
        'unit_label',
        'activation_date',
        'status',
    ];

    protected $casts = [
        'activation_date' => 'date',
    ];

    /**
     * Get all collections for this unit.
     */
    public function collections(): HasMany
    {
        return $this->hasMany(Collection::class, 'terminal_number', 'terminal_number');
    }

    /**
     * Get all maintenance logs for this unit.
     */
    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class, 'terminal_number', 'terminal_number');
    }
}

