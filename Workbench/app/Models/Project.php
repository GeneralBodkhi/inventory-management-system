<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    protected $fillable = [
        'branch_id',
        'name',
        'difficulty_level',
    ];

    /**
     * Филиал, за которым закреплен проект.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Детали, необходимые для данного проекта (через сводную таблицу project_parts).
     */
    public function partTypes(): BelongsToMany
    {
        return $this->belongsToMany(PartType::class, 'project_parts')
            ->withPivot('id', 'is_available', 'count')
            ->withTimestamps();
    }
}