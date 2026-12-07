<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockLayer extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['fifo_date' => 'date', 'original_quantity' => 'decimal:6', 'remaining_quantity' => 'decimal:6', 'unit_cost' => 'decimal:10', 'original_value' => 'decimal:8', 'remaining_value' => 'decimal:8'];

    public function openingStockLine() { return $this->belongsTo(OpeningStockLine::class); }
    public function item() { return $this->belongsTo(Item::class); }
    public function location() { return $this->belongsTo(StockLocation::class, 'location_id'); }
    public function unit() { return $this->belongsTo(Unit::class); }
}
