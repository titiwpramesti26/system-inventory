<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\StockEntry;
use App\Models\DailyUsage;
use App\Models\ItemRequest;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Seed items
        Item::create(['name' => 'All-Purpose Cleaner', 'quantity' => 50]);
        Item::create(['name' => 'Glass Cleaner', 'quantity' => 30]);
        Item::create(['name' => 'Disinfectant Wipes', 'quantity' => 100]);
        Item::create(['name' => 'Trash Bags', 'quantity' => 200]);

        // Seed stock entries
        StockEntry::create(['item_id' => 1, 'quantity' => 20, 'date' => now()]);
        StockEntry::create(['item_id' => 2, 'quantity' => 15, 'date' => now()]);

        // Seed daily usages
        DailyUsage::create(['item_id' => 1, 'quantity_used' => 5, 'date' => now()]);
        DailyUsage::create(['item_id' => 3, 'quantity_used' => 10, 'date' => now()]);

        // Seed item requests
        ItemRequest::create(['item_id' => 2, 'quantity_requested' => 5, 'resident_name' => 'John Doe', 'status' => 'pending']);
        ItemRequest::create(['item_id' => 4, 'quantity_requested' => 10, 'resident_name' => 'Jane Smith', 'status' => 'approved']);
    }
}