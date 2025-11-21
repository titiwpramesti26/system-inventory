<?php

namespace App\Http\Controllers;

use App\Models\DailyUsage;
use App\Models\Item;
use Illuminate\Http\Request;

class DailyUsageController extends Controller
{
    public function index()
    {
        $dailyUsages = DailyUsage::with('item')->get();
        return view('daily_usages.index', compact('dailyUsages'));
    }

    public function create()
    {
        $items = Item::all();
        return view('daily_usages.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity_used' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        DailyUsage::create($request->all());
        return redirect()->route('daily_usages.index')->with('success', 'Daily usage recorded successfully.');
    }

    public function show(DailyUsage $dailyUsage)
    {
        return view('daily_usages.show', compact('dailyUsage'));
    }
}