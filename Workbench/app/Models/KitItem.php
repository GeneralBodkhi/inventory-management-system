<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class KitItem extends Model
{
    protected $fillable = [
        'name',
        'comment',
    ];

    public function warehouseKits(): HasMany
    {
        return $this->hasMany(WarehouseKit::class);
    }

    /**
     * Наборы, в которых присутствует данная деталь.
     */
    public function kits(): BelongsToMany
    {
        return $this->belongsToMany(Kit::class, 'kit_item_pivot')
            ->withPivot('id', 'count')
            ->withTimestamps();
    }
}