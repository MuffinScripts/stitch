

@include('partial.header')

<div class="wrapper">
    <div class="content-page">







        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="mb-3">Makhrooz Customers (Pending Amounts)</h4>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary mr-2">
                            <i class="las la-list mr-1"></i>
                            All Orders
                        </a>
                        <a href="{{ route('orders.create') }}" class="btn btn-primary add-list">
                            <i class="las la-plus mr-3"></i>Add Order
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                @php
                $grandTotal = 0;
                @endphp

                <div class="table-responsive rounded mb-3">
                    <table class="data-tables table mb-0 tbl-server-info">
                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data">
                                <th>#</th>
                                <th>Serial Number</th>
                                <th>Customer Name</th>
                                <th>Phone</th>

                                <th>Makhroz Amount</th>
                                <th>Quantity</th>

                                <th>Status</th>
                                <th>Action</th>

                             </tr>
                        </thead>
                        <tbody class="ligth-body">
                            @forelse($orders as $order)
                            @if($order->makhrooz_amount > 0)
                            @php
                            $grandTotal += $order->makhrooz_amount;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $order->serial_number }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->customer_phone }}</td>


                                <td>{{ $order->makhrooz_amount }}</td>
                                <td>{{ $order->quantity }}</td>

                                </td>
                                <td>
                                    <span class="badge 
                                                    @if($order->status === 'completed') bg-success
                                                    @elseif($order->status === 'delivered') bg-primary
                                                    @else bg-warning
                                                    @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>
    <form action="{{ route('orders.clearMakhrooz') }}" method="POST" style="display:inline;">
        @csrf
        <input type="hidden" name="customer_phone" value="{{ $order->customer_phone }}">
        <input type="hidden" name="customer_name" value="{{ $order->customer_name }}">
        <input type="number" name="payment_amount" class="form-control form-control-sm d-inline" style="width:100px" placeholder="Enter Rs" required>
        <button type="submit" class="btn btn-success btn-sm mt-1">
            <i class="las la-check"></i> Pay
        </button>
    </form>
</td>
                            </tr>
                            @endif
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-danger">No Makhrooz customers found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Grand Total Section -->
                <div class="text-right mt-3">
                    <h5><strong>Grand Total Makhrooz Amount: </strong>
                        <span class="text-danger">{{ number_format($grandTotal, 2) }} PKR</span>
                    </h5>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

@include('partial.footer')