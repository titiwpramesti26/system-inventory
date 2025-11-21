<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'quantity_requested',
        'resident_name',
        'status',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}