<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Requests</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <div class="container">
        <h1>Item Requests</h1>
        <a href="{{ route('item_requests.create') }}" class="btn btn-primary">Request New Item</a>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Quantity Requested</th>
                    <th>Resident Name</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($itemRequests as $request)
                <tr>
                    <td>{{ $request->id }}</td>
                    <td>{{ $request->item->name }}</td>
                    <td>{{ $request->quantity_requested }}</td>
                    <td>{{ $request->resident_name }}</td>
                    <td>{{ $request->status }}</td>
                    <td>
                        <a href="{{ route('item_requests.edit', $request->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('item_requests.destroy', $request->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endsection
</body>
</html>