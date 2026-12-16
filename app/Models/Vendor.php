<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'status',
        'created_by',
        'updated_by',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function taxClasses(): BelongsToMany
    {
        return $this->belongsToMany(
            TaxClass::class,
            'vendor_tax',
            'vendor_id',
            'tax_id'
        )->withTimestamps();
    }

    public function vendorTaxes(): HasMany
    {
        return $this->hasMany(VendorTax::class, 'vendor_id');
    }

}
