
<!DOCTYPE html>
<html>
<head>
    <title>Sale Inventory List</title>
</head>
<body>
    <h1>Sale Inventory List</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif
<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Sale Date</th>
            <th>Actions</th> <!-- New -->
        </tr>
    </thead>
    <tbody>
        @foreach ($sales as $sale)
            <tr>
                <td>{{ $sale->id }}</td>
                <td>{{ $sale->category }}</td>
                <td>{{ $sale->quantity }}</td>
                <td>{{ $sale->total_price }}</td>
                <td>{{ $sale->sale_date }}</td>
                <td>
                    <a href="{{ route('sale_inventory.edit', ['sale_inventory' => $sale->id]) }}">Edit</a> |

              
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html> 

