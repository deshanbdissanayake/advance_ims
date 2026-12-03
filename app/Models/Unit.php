<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    protected $fillable = ['code', 'name', 'allows_fractional', 'active', 'created_by', 'updated_by', 'conversion_unit_id', 'conversion_quantity', 'converted_quantity'];
    protected $casts = ['active' => 'boolean', 'allows_fractional' => 'boolean', 'conversion_quantity' => 'decimal:6', 'converted_quantity' => 'decimal:6'];

    public function baseItems(): HasMany
    {
        return $this->hasMany(Item::class, 'base_unit_id');
    }

    public function conversionUnit(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(self::class, 'conversion_unit_id');
    }

    public function dependentUnits(): HasMany
    {
        return $this->hasMany(self::class, 'conversion_unit_id');
    }

    public function getConversionLabelAttribute(): ?string
    {
        if (!$this->conversion_unit_id || !$this->conversionUnit) return null;
        $format = fn($value) => rtrim(rtrim($value, '0'), '.');
        return $format($this->conversion_quantity).' '.$this->code.' = '.$format($this->converted_quantity).' '.$this->conversionUnit->code;
    }
}
