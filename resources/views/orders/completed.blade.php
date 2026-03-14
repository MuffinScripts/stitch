@include('partial.header')

<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="header-title">
                            <h4 class="card-title">Completed Orders</h4>
                        </div>
                        <div class="d-flex mr-2">

                            <a href="{{ route('orders.index') }}" class="btn btn-success">
                                <i class="las la-check-double mr-1"></i> Incomplete Orders
                            </a>
                            <a href="{{ route('orders.delivered') }}" class="btn btn-primary">
                                <i class="las la-plus mr-1"></i> Delivered Order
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

                                        <!-- <th>Total Amount</th> -->
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">
                                    @forelse($orders as $order)
                                    @if($order->status === 'completed')
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $order->serial_number }}</td>
                                        <td>{{ $order->customer_name }}</td>
                                        <td>{{ $order->customer_phone }}</td>
                                        <!-- <td>{{ $order->total_amount }}</td> -->
<!-- 
                                        <td>
                                            {{ 
            number_format(
                ($order->makhrooz_amount ?? 0) - ($order->total_amount ?? 0),
                2
            )}}
                                        </td> -->
                                        <td>{{ $order->total_amount }}</td>                                        
                                        <td>{{ $order->received_amount }}</td>                                        
                                        <td class="makhrooz-amount"></td>

                                        <td>{{ $order->balance_amount }}</td>

                                        <td>{{ $order->quantity }}</td>
                                        <td>
                                            <!-- Status Dropdown -->
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-success dropdown-toggle"
                                                    type="button" data-toggle="dropdown">
                                                    {{ ucfirst($order->status) }}
                                                </button>
                                                <div class="dropdown-menu">


                                                    <form action="{{ route('orders.updateStatusI', $order->id) }}"
                                                        method="POST" class="px-3 py-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="incomplete">
                                                        <button type="submit" class="btn btn-link p-0 text-danger">Mark
                                                            as
                                                            Incomplete</button>
                                                    </form>

                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center list-action">
                                                <!-- Mark as Delivered -->
                                                <button class="btn btn-success btn-sm mr-2" data-toggle="modal"
                                                    data-target="#paymentModal{{ $order->id }}">
                                                    Delivered </button>

                                                
                                                <!-- Delete -->
<form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirmDelete(this)">
    @csrf
    @method('DELETE')
    <button type="submit" class="badge bg-danger border-0">
        Delete
    </button>
</form>

        <div class="btn-group ml-2">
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

                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Payment Modal -->
                                    <div class="modal fade" id="paymentModal{{ $order->id }}" tabindex="-1"
                                        role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <form action="{{ route('orders.update', $order->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Finalize Order for
                                                            {{ $order->customer_name }}</h5>
                                                        <button type="button" class="close"
                                                            data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                    <p><strong>Order Amount:</strong>
                                                            {{ number_format($order->total_amount, 2) }}</p>
                                                            <p><strong>Received Amount:</strong>
                                                            {{ number_format($order->received_amount, 2) }}</p>
                                     
                                                            <p><strong>Previous Amount:</strong> <span class="makhrooz-display">0.00</span></p>
                                                             <p><strong>Pending Amount:</strong>
                                                            {{ number_format($order->balance_amount, 2) }}</p>
                                                            
                                                            
                                                            
                                                          <div class="form-group">
                                                            <label for="receiving_amount">Receiving
                                                                Amount</label>
                                                            <input type="number" name="receiving_amount"
                                                                class="form-control"
                                                                placeholder="Enter amount to receive" min="0">
                                                        </div>
                                                        <div class="form-group">
    <label for="discount">Discount</label>
    <input type="number" name="discount" class="form-control"
        placeholder="Enter discount amount" min="0" value="0">
</div>

                                                        <!-- Hidden Fields -->
                                                        <input type="hidden" name="status" value="delivered">
                                                        <input type="hidden" name="customer_name"
                                                            value="{{ $order->customer_name }}">
                                                        <input type="hidden" name="customer_phone"
                                                            value="{{ $order->customer_phone }}">
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-success">Mark
                                                            as Delivered</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No completed orders found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // ✅ Main calculation function
    function calculateMakhroozAndTotals() {
        let totalOrder = 0;
        let totalBalance = 0;
        let totalMakhrooz = 0;

        document.querySelectorAll(".tbl-server-info tbody tr").forEach(function(row) {
            let orderAmount = parseFloat(row.children[4]?.textContent.trim()) || 0;
            let receivedAmount = parseFloat(row.children[5]?.textContent.trim()) || 0;
            let balanceAmount = parseFloat(row.children[7]?.textContent.trim()) || 0; // updated index for Pending Amount

            totalOrder += orderAmount;
            totalBalance += balanceAmount;

            // Calculate makhrooz = (orderAmount - receivedAmount - balanceAmount)
            let makhrooz = (orderAmount - receivedAmount) - balanceAmount;
            if (makhrooz < 0) makhrooz = Math.abs(makhrooz);

            // Save to table and data attribute
            row.dataset.makhrooz = makhrooz.toFixed(2);

            const cell = row.querySelector(".makhrooz-amount");
            if (cell) cell.textContent = makhrooz.toFixed(2);

            totalMakhrooz += makhrooz;
        });

        // Footer totals
        let tfoot = document.querySelector(".tbl-server-info tfoot");
        if (!tfoot) {
            tfoot = document.createElement("tfoot");
            document.querySelector(".tbl-server-info").appendChild(tfoot);
        }

        tfoot.innerHTML = `
            <tr class="bg-success text-white">
                <th colspan="4" style="text-align:right">Totals:</th>
                <th>${totalOrder.toFixed(2)}</th>
                <th></th>
                <th>${totalMakhrooz.toFixed(2)}</th>
                <th>${totalBalance.toFixed(2)}</th>
                <th colspan="3"></th>
            </tr>
        `;
    }

    // Initial run + when DataTables redraws
    calculateMakhroozAndTotals();
    $(document).on('draw.dt', calculateMakhroozAndTotals);

    // ✅ When any modal opens
    $('.modal').on('show.bs.modal', function (e) {
        const button = $(e.relatedTarget);
        const row = button.closest('tr')[0];

        const orderAmount = parseFloat(row.children[4]?.textContent.trim()) || 0;
        const receivedAmount = parseFloat(row.children[5]?.textContent.trim()) || 0;
        const balanceAmount = parseFloat(row.children[7]?.textContent.trim()) || 0;
        const makhrooz = parseFloat(row.dataset.makhrooz || 0).toFixed(2);

        // Show inside modal
        $(this).find('.makhrooz-display').text(makhrooz);
    });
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