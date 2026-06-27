<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    /**
     * Атрибуты, доступные для массового заполнения.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'address',
        'city',
    ];

    /**
     * Пользователи, прикрепленные к филиалу.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Наборы для малышей в этом филиале.
     */
    public function kits(): HasMany
    {
        return $this->hasMany(Kit::class);
    }

    /**
     * Проекты, привязанные к филиалу.
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Детали на складе данного филиала.
     */
    public function warehouseParts(): HasMany
    {
        return $this->hasMany(WarehousePart::class);
    }

        public function warehouseKits(): HasMany
    {
        return $this->hasMany(WarehouseKit::class);
    }
}