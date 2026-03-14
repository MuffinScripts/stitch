@include('partial.header')

<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="header-title">
                            <h4 class="card-title">Customer List</h4>
                        </div>
                        <div class="d-flex mr-2">
                            <a href="{{ route('orders.index') }}" class="btn btn-primary">
                                <i class="las la-arrow-left mr-1"></i> Back to Orders
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="table-responsive rounded mb-3">
                            <table class="data-tables table-bordered table mb-0 tbl-server-info">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>#</th>
                                        <th>Customer Name</th>
                                        <th>Phone Number</th>
                                                            <th>WhatsApp</th> {{-- ✅ New Column --}}

                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($customers as $index => $customer)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $customer->customer_name }}</td>
                                            <td>{{ $customer->customer_phone }}</td>
<td class="text-center">
    @if(!empty($customer->customer_phone))
        @php
            // Remove spaces and non-numeric characters
            $phone = preg_replace('/[^0-9]/', '', $customer->customer_phone);

            // If number starts with 0 (like 03xxxxxxxxx), replace with 92
            if (strpos($phone, '0') === 0) {
                $phone = '92' . substr($phone, 1);
            }

            // If user entered +92 already, clean it up
            if (strpos($phone, '92') !== 0) {
                $phone = '92' . $phone;
            }
        @endphp

        <a href="https://wa.me/{{ $phone }}" 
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
                                            <td colspan="3" class="text-center text-danger">No customers found.</td>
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

@include('partial.footer')
