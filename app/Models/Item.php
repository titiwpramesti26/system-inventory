<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'quantity'];

    public function stockEntries()
    {
        return $this->hasMany(StockEntry::class);
    }

    public function dailyUsages()
    {
        return $this->hasMany(DailyUsage::class);
    }

    public function itemRequests()
    {
        return $this->hasMany(ItemRequest::class);
    }
}