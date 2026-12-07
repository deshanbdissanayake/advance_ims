<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockLocation extends Model
{
    protected $table = 'locations';
    protected $fillable = ['code', 'name', 'type', 'main_slot', 'description', 'active', 'created_by', 'updated_by'];
    protected $casts = ['active' => 'boolean'];

    public function balances() { return $this->hasMany(StockBalance::class, 'location_id'); }
}
