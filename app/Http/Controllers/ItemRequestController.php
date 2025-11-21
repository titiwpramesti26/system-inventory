<?php

namespace App\Http\Controllers;

use App\Models\ItemRequest;
use Illuminate\Http\Request;

class ItemRequestController extends Controller
{
    public function index()
    {
        $itemRequests = ItemRequest::all();
        return view('item_requests.index', compact('itemRequests'));
    }

    public function create()
    {
        return view('item_requests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity_requested' => 'required|integer|min:1',
            'resident_name' => 'required|string|max:255',
        ]);

        ItemRequest::create($request->all());

        return redirect()->route('item_requests.index')->with('success', 'Item request created successfully.');
    }

    public function update(Request $request, ItemRequest $itemRequest)
    {
        $request->validate([
            'status' => 'required|string|in:pending,approved,denied',
        ]);

        $itemRequest->update($request->all());

        return redirect()->route('item_requests.index')->with('success', 'Item request updated successfully.');
    }
}