@auth

@include('partial.header')

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">

            {{-- ✅ Filter Form (Top of Page) --}}
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('sale_inventory.index') }}" class="row align-items-end">
                        <div class="col-md-3">
                            <label for="start_date">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control"
                                value="{{ request('start_date') ?? now()->startOfMonth()->toDateString() }}">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date">End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control"
                                value="{{ request('end_date') ?? now()->endOfMonth()->toDateString() }}">
                        </div>
                        <div class="col-md-3 mt-3">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                        </div>
                        <div class="col-md-3 mt-3 d-flex justify-content-end">
                            <a href="{{ route('sale_inventory.create') }}" class="btn btn-success">
                                <i class="las la-plus mr-2"></i> Sale Inventory
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ✅ Inventory Table --}}
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="mb-3">Inventory Sell List</h4>
                    <div class="table-responsive rounded mb-3">
                        <table class=" table data-tables table-bordered mb-0 tbl-server-info">
                            <thead class="bg-white text-uppercase">
                                <tr class="ligth ligth-data">

                                    <th>#</th>
                                    <th>Category</th>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                    <th>Total Price</th>
                                    <th>Sale Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="ligth-body">
                                @foreach ($inventories as $item)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->category }}</td>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->total_price }}</td>
                                    <td>{{ $item->sale_date }}</td>
                                    <td>
                                            <div class="d-flex align-items-center gap-3 justify-content-center" >
                                                <!-- Edit -->
                                                <a class="btn btn-info btn-sm mr-2"
                                                    href="{{ route('sale_inventory.edit', $item->id) }}">
                                                    Edit
                                                </a>

                                                <!-- Delete -->
                                                <form action="{{ route('sale_inventory.destroy', $item->id) }}" method="POST"
                                                    style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
<button type="button" class="btn btn-danger btn-sm mr-2"
    onclick="confirmDelete(this)">
    Delete
</button>
                                                </form>

                                        </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ✅ Sale Summary --}}
            @if(request('start_date') && request('end_date'))
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Sale Summary from {{ request('start_date') }} to {{ request('end_date') }}</h5>
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>Category</th>
                                <th>Total Quantity</th>
                                <th>Total Sale (Rs.)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customPurchases as $category => $summary)
                            <tr>
                                <td>{{ $category }}</td>
                                <td>{{ $summary->total_qty }}</td>
                                <td>Rs. {{ number_format($summary->total_price) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
<script>
function confirmDelete(button) {
    const password = prompt("Enter password to delete:");

    if (password === null) {
        // user pressed cancel
        return false;
    }

    if (password === "done") {
        // Find the nearest form and submit
        button.closest("form").submit();
    } else {
        alert("Incorrect password! Deletion cancelled.");
        return false;
    }
}
</script>

@include('partial.footer')
@else
<script>
window.location.href = "{{ route('login') }}";
</script>
@endauth