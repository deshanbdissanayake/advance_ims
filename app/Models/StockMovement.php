<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    public $timestamps = false;
    protected $guarded = ['id'];
    protected $casts = ['quantity' => 'decimal:6', 'value' => 'decimal:8', 'movement_date' => 'date', 'created_at' => 'datetime'];

    public function openingStockLine() { return $this->belongsTo(OpeningStockLine::class); }
    public function item() { return $this->belongsTo(Item::class); }
    public function location() { return $this->belongsTo(StockLocation::class, 'location_id'); }
    public function unit() { return $this->belongsTo(Unit::class); }
}
