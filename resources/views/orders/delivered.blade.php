@include('partial.header')

<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="header-title">
                            <h4 class="card-title">Delivered Orders</h4>
                        </div>
                        <div class="d-flex mr-2">
                            <a href="{{ route('orders.completed') }}" class="btn btn-success">
                                <i class="las la-check-double mr-1"></i> Completed Orders
                            </a>
                            <a href="{{ route('orders.create') }}" class="btn btn-primary">
                                <i class="las la-plus mr-1"></i> Add Order
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="table-responsive rounded mb-3">
                            <table class="data-tables table-bordered table mb-0 tbl-server-info">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>#</th>
                                        <th>Serial Number</th>
                                        <th>Customer Name</th>
                                        <th>Phone</th>
                                        <th>Order Amount</th>
                                        <th>Received Amount</th>

                                        <th>Quantity</th>
                                        <th>Status</th>
                                        <th>Delivered On</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($orders as $order)
                                    @if ($order->status === 'delivered')
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $order->serial_number }}</td>
                                        <td>{{ $order->customer_name }}</td>
                                        <td>{{ $order->customer_phone }}</td>
                                        <td>{{ number_format($order->total_amount, 2) }}</td>
                                        <td>{{ number_format($order->received_amount, 2) }}</td>

                                        <td>{{ $order->quantity }}</td>

                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-success" type="button" data-toggle="dropdown">
                                                    {{ ucfirst($order->status) }}
                                                </button>
                                          
                                            </div>
                                        </td>

                                        <td>{{ $order->updated_at->format('d M Y') }}</td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <!-- Share Dropdown -->
                                         

                                                <!-- Edit Button -->
                                                <a class="badge badge-info mr-2" href="{{ route('orders.edit', $order->id) }}">
                                                    Edit
                                                </a>

                                                <!-- Delete Button -->
                                                <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirmDelete(this)">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="badge bg-danger border-0">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endif
                                    @empty
                                    <tr>
                                        <td colspan="12" class="text-center text-danger">No delivered orders found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div> <!-- /.table-responsive -->
                    </div> <!-- /.card-body -->
                </div> <!-- /.card -->
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(form) {
    // Step 1: Confirm the delete action
    const confirmation = confirm("Are you sure you want to delete this order?");
    if (!confirmation) {
        return false; // stop if user cancels
    }

    // Step 2: Ask for password
    const password = prompt("Enter password to confirm deletion:");

    // Step 3: Validate password
    if (password === "done") {
        return true; // ✅ proceed with deletion
    } else if (password === null) {
        // user pressed Cancel
        return false;
    } else {
        alert("❌ Incorrect password. Deletion cancelled.");
        return false; // stop submission
    }
}
</script>



@include('partial.footer')
