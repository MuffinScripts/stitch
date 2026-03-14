@auth

<!DOCTYPE html>
<html>
<head>
    <title>Stock Status</title>
</head>
<body>
    <h1>Stock Status Per Category</h1>

    <form method="GET" action="{{ route('stock.status') }}">
        <label>From Date:</label>
        <input type="date" name="from_date" required>

        <label>To Date:</label>
        <input type="date" name="to_date" required>

        <button type="submit">Filter Sales</button>
    </form>

    @if(isset($filteredSales))
        <h2>Sales Between {{ request('from_date') }} and {{ request('to_date') }}</h2>
        <table border="1" cellpadding="10">
            <tr>
                <th>Category</th>
                <th>Sold Quantity</th>
            </tr>
            @foreach($filteredSales as $item)
                <tr>
                    <td>{{ $item['category'] }}</td>
                    <td>{{ $item['sold'] }}</td>
                </tr>
            @endforeach
        </table>
        <br>
    @endif

    <h2>Overall Stock Status</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Category</th>
            <th>Total Purchased</th>
            <th>Total Sold</th>
            <th>Available Stock</th>
        </tr>
        @foreach($stockData as $stock)
            <tr>
                <td>{{ $stock['category'] }}</td>
                <td>{{ $stock['purchased'] }}</td>
                <td>{{ $stock['sold'] }}</td>
                <td>{{ $stock['available'] }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
@else
    <script>window.location.href = "{{ route('login') }}";</script>
@endauth