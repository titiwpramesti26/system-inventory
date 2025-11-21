<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Item Request</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <div class="container">
        <h1>Create Item Request</h1>
        <form action="{{ route('item_requests.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="item_id">Item</label>
                <select name="item_id" id="item_id" class="form-control" required>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="quantity_requested">Quantity Requested</label>
                <input type="number" name="quantity_requested" id="quantity_requested" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="resident_name">Resident Name</label>
                <input type="text" name="resident_name" id="resident_name" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit Request</button>
        </form>
    </div>
    @endsection
</body>
</html>