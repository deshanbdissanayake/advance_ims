<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpeningStockLine extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['quantity' => 'decimal:6', 'unit_cost' => 'decimal:8', 'stock_quantity' => 'decimal:6', 'stock_unit_cost' => 'decimal:10', 'total_value' => 'decimal:8', 'fifo_date' => 'date', 'conversion_snapshot' => 'array', 'unit_path_ids' => 'array'];

    public function openingStock() { return $this->belongsTo(OpeningStock::class); }
    public function item() { return $this->belongsTo(Item::class); }
    public function location() { return $this->belongsTo(StockLocation::class, 'location_id'); }
    public function unit() { return $this->belongsTo(Unit::class); }
    public function layer() { return $this->hasOne(StockLayer::class); }
}
