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
@include('partial.header')

<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="header-title">
                            <h4 class="card-title">Incomplete Orders</h4>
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

                                        <th>Previous Amount</th>
                                        <th>Pending Amount</th>

                                        <th>Quantity</th> 


                                        <th>Status</th>

                                        <th>Actions</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($orders as $order)
                                    @if ($order->status !== 'completed')
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $order->serial_number }}</td>

                                        <td>{{ $order->customer_name }}</td>
                                        <td>{{ $order->customer_phone }}</td>
                                        <td>{{ $order->total_amount }}</td>                                        
                                        <td>{{ $order->received_amount }}</td> 
                                        <td class="makhrooz-amount"></td>
                                        <td>{{ $order->balance_amount }}</td>
                                        <td>{{ $order->quantity }}</td>
<!-- 
                                        <td>
                                            {{ 
            number_format(
                ($order->makhrooz_amount ?? 0) - ($order->total_amount ?? 0),
                2
            )}}
                                        </td> -->

                                        <!-- <td>{{ $order->makhrooz_amount }}</td> -->
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-warning btn-sm dropdown-toggle" type="button"
                                                    id="dropdownStatus{{ $order->id }}" data-toggle="dropdown"
                                                    aria-haspopup="true" aria-expanded="false">
                                                    On Hold
                                                </button>
                                                <div class="dropdown-menu"
                                                    aria-labelledby="dropdownStatus{{ $order->id }}">
                                                    <form action="{{ route('orders.updateStatus', $order->id) }}"
                                                        method="POST" class="px-3 py-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="completed">
                                                        <button type="submit" class="btn btn-link p-0 text-success">Mark
                                                            as Completed</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
    <div class="d-flex align-items-center">
        <!-- Share Dropdown -->
        <div class="btn-group mr-2">
            <button class="btn btn-sm btn-success dropdown-toggle" type="button" data-toggle="dropdown">
                Share
            </button>
            <div class="dropdown-menu">
                <!-- Download PDF -->
                <a href="{{ route('orders.download.pdf', $order->id) }}" class="dropdown-item">
                    <i class="las la-file-pdf"></i> Download PDF
                </a>

                <!-- Share PDF on WhatsApp -->
                @php
                    $pdfLink = route('orders.download.pdf', $order->id);
                    $whatsappText = urlencode("📄 Order PDF:\n{$pdfLink}");
                    $whatsappUrl = "https://web.whatsapp.com/send?text={$whatsappText}";
                @endphp
                <a href="{{ $whatsappUrl }}" target="_blank" class="dropdown-item">
                    <i class="lab la-whatsapp"></i> Share PDF on WhatsApp
                </a>
            </div>
        </div>

        <!-- Edit Button -->
        <a class="badge badge-info mr-2" href="{{ route('orders.edit', $order->id) }}">
            Edit
        </a>

        <!-- Delete Button -->
<form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirmDelete(this)">
    @csrf
    @method('DELETE')
    <button type="submit" class="badge bg-danger border-0 mr-2">
        Delete
    </button>
</form>
    </div>
</td>

                                    </tr>
                                    @endif
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-danger">No incomplete orders found.</td>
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
document.addEventListener("DOMContentLoaded", function() {
    function calculateMakhrooz() {
        let totalOrder = 0;
        let totalReceived = 0;
        let totalMakhrooz = 0;
        let totalPending = 0;

        document.querySelectorAll(".tbl-server-info tbody tr").forEach(function(row) {
            let orderAmount = parseFloat(row.children[4]?.textContent.trim()) || 0;
            let receivedAmount = parseFloat(row.children[5]?.textContent.trim()) || 0;
            let pendingAmount = parseFloat(row.children[7]?.textContent.trim()) || 0; // your Pending Amount col index

            // Calculate makhrooz (previous amount)
            let makhrooz = orderAmount - receivedAmount - pendingAmount;
            if (isNaN(makhrooz)) makhrooz = 0;
            if (makhrooz < 0) makhrooz = Math.abs(makhrooz);

            // Display in table
            const cell = row.querySelector(".makhrooz-amount");
            if (cell) {
                cell.textContent = makhrooz.toFixed(2);
            }

            // Update totals
            totalOrder += orderAmount;
            totalReceived += receivedAmount;
            totalPending += pendingAmount;
            totalMakhrooz += makhrooz;
        });

        // Create/update footer
        let tfoot = document.querySelector(".tbl-server-info tfoot");
        if (!tfoot) {
            tfoot = document.createElement("tfoot");
            document.querySelector(".tbl-server-info").appendChild(tfoot);
        }

        tfoot.innerHTML = `
            <tr class="bg-success text-white">
                <th colspan="4" style="text-align:right">Totals:</th>
                <th>${totalOrder.toFixed(2)}</th>
                <th>${totalReceived.toFixed(2)}</th>
                <th>${totalMakhrooz.toFixed(2)}</th>
                <th>${totalPending.toFixed(2)}</th>
                <th colspan="3"></th>
            </tr>
        `;
    }

    // Initial calculation
    calculateMakhrooz();

    // Recalculate on DataTables redraw
    $(document).on('draw.dt', calculateMakhrooz);
});
</script>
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