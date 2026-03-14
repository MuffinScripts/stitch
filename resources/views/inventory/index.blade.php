@auth

@include('partial.header')

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">

            {{-- ✅ QUICK FILTER like Dashboard Summary --}}
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('inventory.index') }}" class="row align-items-end">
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
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary mt-3 w-100">Filter</button>
                        </div>


                        <div class="col-md-3 d-flex justify-content-end mt-3">
                            <a href="{{ route('inventory.create') }}" class="btn btn-success"><i
                                    class="las la-plus mr-2"></i>Add Inventory</a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ✅ Inventory Title --}}
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="mb-3">Inventory List</h4>
                </div>
            </div>

            {{-- ✅ Success Message --}}
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- ✅ Inventory Table --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="card mb-4">
                        <div class="card-body table-responsive">
                            <table class="table data-tables table-bordered tbl-server-info mb-0">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">

                                        <th>#</th>
                                        <th>Category</th>
                                        <th>product name</th>
                                        <th>Quantity</th>
                                        <th>Total Price</th>
                                        <th>Entry Date</th>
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
                                        <td>Rs. {{ number_format($item->total_price) }}</td>
                                        <td>{{ $item->entry_date }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3 justify-content-center" >
                                                <!-- Edit -->
                                                <a class="btn btn-info btn-sm mr-2"
                                                    href="{{ route('inventory.edit', $item->id) }}">
                                                    Edit
                                                </a>

                                                <!-- Delete -->
                                                <form action="{{ route('inventory.destroy', $item->id) }}" method="POST"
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
            </div>

            {{-- ✅ Summary Table (if filter applied) --}}
            @if(request('start_date') && request('end_date'))
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Purchase Summary from {{ request('start_date') }} to {{ request('end_date') }}</h5>
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>Category</th>
                                <th>Total Quantity</th>
                                <th>Total Purchase (Rs.)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                            <tr>
                                <td>{{ $category }}</td>
                                <td>{{ $customPurchases[$category]->total_qty ?? 0 }}</td>
                                <td>Rs. {{ number_format($customPurchases[$category]->total_price ?? 0) }}</td>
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
    const password = prompt("Enter password to confirm deletion:");

    if (password === "done") {
        if (confirm("Are you sure you want to delete this entry?")) {
            // Find the parent form and submit
            button.closest('form').submit();
        }
    } else if (password !== null) {
        alert("Incorrect password!");
    }
}
</script>

@include('partial.footer')

@else
<script>
window.location.href = "{{ route('login') }}";
</script>


@endauth