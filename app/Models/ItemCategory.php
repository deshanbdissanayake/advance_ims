<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ItemCategory extends Model
{
    protected $fillable = ['code', 'name', 'description', 'active', 'created_by', 'updated_by'];
    protected $casts = ['active' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'category_id');
    }
}
