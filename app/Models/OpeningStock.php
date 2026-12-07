<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpeningStock extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['opening_date' => 'date', 'posted_at' => 'datetime', 'reversed_at' => 'datetime'];

    public function lines() { return $this->hasMany(OpeningStockLine::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function poster() { return $this->belongsTo(User::class, 'posted_by'); }
    public function reverser() { return $this->belongsTo(User::class, 'reversed_by'); }
}
