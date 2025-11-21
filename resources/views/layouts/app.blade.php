<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dormitory Cleaning Inventory')</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body>
    <div id="app">
        <nav>
            <ul>
                <li><a href="{{ route('items.index') }}">Items</a></li>
                <li><a href="{{ route('stock_entries.create') }}">Add Stock Entry</a></li>
                <li><a href="{{ route('daily_usages.index') }}">Daily Usage</a></li>
                <li><a href="{{ route('item_requests.index') }}">Item Requests</a></li>
            </ul>
        </nav>

        <main>
            @yield('content')
        </main>

        <footer>
            <p>&copy; {{ date('Y') }} Dormitory Cleaning Inventory</p>
        </footer>
    </div>
    <script src="{{ mix('js/app.js') }}"></script>
</body>
</html>