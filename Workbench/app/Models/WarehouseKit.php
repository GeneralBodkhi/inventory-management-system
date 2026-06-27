<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarehouseKit extends Model
{
    protected $fillable = [
        'branch_id',
        'kit_id',
        'count',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function kit(): BelongsTo
    {
        return $this->belongsTo(KitItem::class, 'kit_id');
    }
}