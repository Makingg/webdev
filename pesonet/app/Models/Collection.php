<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Collection extends Model
{
    protected $primaryKey = 'collection_id';

    protected $fillable = [
        'terminal_number',
        'collection_date',
        'amount_collected',
    ];

    protected $casts = [
        'collection_date' => 'date',
        'amount_collected' => 'decimal:2',
    ];

    /**
     * Get the unit this collection belongs to.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'terminal_number', 'terminal_number');
    }
}

