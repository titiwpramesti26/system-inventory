<?php

namespace App\Http\Controllers;

use App\Models\StockEntry;
use App\Models\Item;
use Illuminate\Http\Request;

class StockEntryController extends Controller
{
    public function index()
    {
        $stockEntries = StockEntry::with('item')->get();
        return view('stock_entries.index', compact('stockEntries'));
    }

    public function create()
    {
        $items = Item::all();
        return view('stock_entries.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        StockEntry::create($request->all());
        return redirect()->route('stock_entries.index')->with('success', 'Stock entry created successfully.');
    }

    public function show($id)
    {
        $stockEntry = StockEntry::with('item')->findOrFail($id);
        return view('stock_entries.show', compact('stockEntry'));
    }
}