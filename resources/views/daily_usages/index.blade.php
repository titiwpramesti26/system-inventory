<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Usages</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <div class="container">
        <h1>Daily Usages</h1>
        <a href="{{ route('daily_usages.create') }}" class="btn btn-primary">Add Daily Usage</a>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Quantity Used</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dailyUsages as $usage)
                <tr>
                    <td>{{ $usage->id }}</td>
                    <td>{{ $usage->item->name }}</td>
                    <td>{{ $usage->quantity_used }}</td>
                    <td>{{ $usage->date->format('Y-m-d') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endsection
</body>
</html>