@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Item</h1>

    <form action="{{ route('items.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Item Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $item->name) }}" required>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" class="form-control" id="quantity" name="quantity" value="{{ old('quantity', $item->quantity) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Item</button>
    </form>

    <a href="{{ route('items.index') }}" class="btn btn-secondary mt-3">Back to Inventory</a>
</div>
@endsection