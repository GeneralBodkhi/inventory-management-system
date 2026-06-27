<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PartType extends Model
{
    protected $fillable = [
        'name',
        'comment',
    ];

    /**
     * Наличие данной детали на разных складах (филиалах).
     */
    public function warehouseParts(): HasMany
    {
        return $this->hasMany(WarehousePart::class);
    }

    /**
     * Проекты, в которых используется этот тип детали.
     */
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_parts')
            ->withPivot('id', 'is_available')
            ->withTimestamps();
    }
}