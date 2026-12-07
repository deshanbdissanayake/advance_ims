<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockBalance extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['quantity' => 'decimal:6', 'value' => 'decimal:8'];

    public function item() { return $this->belongsTo(Item::class); }
    public function location() { return $this->belongsTo(StockLocation::class, 'location_id'); }
    public function unit() { return $this->belongsTo(Unit::class); }
}
