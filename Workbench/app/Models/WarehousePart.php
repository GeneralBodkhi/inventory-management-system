<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarehousePart extends Model
{
    protected $fillable = [
        'branch_id',
        'part_type_id',
        'count',
    ];

    /**
     * Филиал (склад), где находится деталь.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Тип детали.
     */
    public function partType(): BelongsTo
    {
        return $this->belongsTo(PartType::class);
    }
}