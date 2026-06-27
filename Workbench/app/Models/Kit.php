<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Kit extends Model
{
    /**
     * Атрибуты, доступные для массового заполнения.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'number',
        'branch_id',
    ];

    /**
     * Филиал, к которому относится данный комплект.
     * * @return BelongsTo
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Состав комплекта (элементы/детали через сводную таблицу kit_item_pivot).
     * * @return BelongsToMany
     */
    public function items(): BelongsToMany
    {
        return $this->belongsToMany(KitItem::class, 'kit_item_pivot')
            ->withPivot('id', 'count')
            ->withTimestamps();
    }
}