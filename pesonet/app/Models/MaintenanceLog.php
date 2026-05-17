<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceLog extends Model
{
    protected $primaryKey = 'log_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'log_id',
        'terminal_number',
        'status',
        'notes',
        'log_date',
    ];

    protected $casts = [
        'log_date' => 'date',
    ];

    
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'terminal_number', 'terminal_number');
    }

    public static function nextLogId(): string
    {
        return 'LOG-' . strtoupper(substr(uniqid(), -6));
    }
}
