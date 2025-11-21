<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'quantity',
        'date',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}