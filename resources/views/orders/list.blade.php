@include('partial.header')

<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="header-title">
                            <h4 class="card-title">All Orders List</h4>
                        </div>
                        <div>
                            <a href="{{ route('orders.create') }}" class="btn btn-primary">
                                <i class="las la-plus mr-1"></i> Add Order
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="data-tables table table-bordered table-striped mb-0 tbl-server-info">
                                <thead class="bg-light text-uppercase">
                                    <tr>
                                        <th>#</th>
                                        <th>Serial Number</th>
                                        <th>Customer Name</th>
                                        <th>Phone</th>
                                        <th>Order Amount</th>
                                        <th>Received Amount</th>
                                        <th>Balance Amount</th>
                                        <th>Makhrooz Amount</th>
                                        <th>Status</th>
                                                            <th>WhatsApp</th> {{-- ✅ New Column --}}

                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($orders as $order)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $order->serial_number }}</td>
                                            <td>{{ $order->customer_name }}</td>
                                            <td>{{ $order->customer_phone }}</td>
                                            <td>{{ number_format($order->total_amount, 2) }}</td>
                                            <td>{{ number_format($order->received_amount, 2) }}</td>
                                            <td>{{ number_format($order->balance_amount, 2) }}</td>
                                            <td>{{ number_format($order->makhrooz_amount, 2) }}</td>
                                            <td>
                                                @if ($order->status === 'completed')
                                                    <span class="badge badge-success">Completed</span>
                                                @elseif ($order->status === 'delivered')
                                                    <span class="badge badge-info">Delivered</span>
                                                @elseif ($order->status === 'incomplete')
                                                    <span class="badge badge-warning">Incomplete</span>
                                                @else
                                                    <span class="badge badge-secondary">{{ ucfirst($order->status) }}</span>
                                                @endif
                                            </td>
<td class="text-center">
    @if(!empty($order->customer_phone))
        @php
            // Remove spaces and non-numeric characters
            $phone = preg_replace('/[^0-9]/', '', $order->customer_phone);

            // If number starts with 0 (like 03xxxxxxxxx), replace with 92
            if (strpos($phone, '0') === 0) {
                $phone = '92' . substr($phone, 1);
            }

            // If user entered +92 already, clean it up
            if (strpos($phone, '92') !== 0) {
                $phone = '92' . $phone;
            }

            // Optional message (URL-encoded)
            $message = urlencode("Hello {$order->customer_name}, your order (Serial #{$order->serial_number}) is ready for update!");
        @endphp

        <a href="https://wa.me/{{ $phone }}?text={{ $message }}" 
           target="_blank" 
           class="btn btn-success btn-sm">
           <i class="lab la-whatsapp"></i> Chat
        </a>
    @else
        <span class="text-muted">No number</span>
    @endif
</td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-danger">No orders found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div> <!-- /.card-body -->
                </div> <!-- /.card -->
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".tbl-server-info tbody tr").forEach(row => {
        let orderAmount = parseFloat(row.children[4]?.textContent) || 0;
        let received = parseFloat(row.children[5]?.textContent) || 0;
        let balance = parseFloat(row.children[6]?.textContent) || 0;
        let makhrooz = (orderAmount - balance) - received;
        if (makhrooz < 0) makhrooz = 0;
        row.children[7].textContent = makhrooz.toFixed(2);
    });
});
</script>

@include('partial.footer')
