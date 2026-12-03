<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'item_code',
        'description',
        'category',
        'unit',
        'average_cost',
        'active',
        'name',
        'category_id',
        'base_unit_id',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'average_cost' => 'float',
        'active'       => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function itemCategory(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ItemCategory::class, 'category_id');
    }

    public function baseUnit(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

}
