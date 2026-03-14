@include('partial.header')
{{-- ✅ Filter Form --}}

<div class="wrapper">
    <div class="content-page">

        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">

                    {{-- ✅ Page Header --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
    <h4 class="heading-box">Dashboard Summary</h4>
</div>


                    {{-- ✅ Filter Form --}}
        {{-- ✅ Filter Form --}}
        <div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('dashboard.summary') }}">
            <div class="row">
                {{-- 🔄 Show this only for Admin --}}
                @if($isAdmin)
                <div class="col-md-4 mb-3">
                    <label for="branch_id">Branch</label>
                    <select name="branch_id" class="form-control" onchange="this.form.submit()">
                        <option value="">-- Select Branch --</option>
                        @foreach($allBranches as $branch)
                            <option value="{{ $branch->id }}" {{ $selectedBranch == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                {{-- 🔄 Date Filter Type --}}
                <div class="col-md-4 mb-3">
                    <label for="filter">Date Filter</label>
                    <select name="filter" id="filter" class="form-control" onchange="toggleDateInputs(this.value)">
                        <option value="monthly" {{ $filterType == 'monthly' ? 'selected' : '' }}>This Month</option>
                        <option value="custom" {{ $filterType == 'custom' ? 'selected' : '' }}>Custom Range</option>
                        <option value="all" {{ $filterType == 'all' ? 'selected' : '' }}>All (From Day One)</option>
                    </select>
                </div>

                {{-- 🔄 Custom Date Range (only visible if "custom" selected) --}}
                <div class="col-md-4 mb-3 custom-date" style="{{ $filterType == 'custom' ? '' : 'display:none;' }}">
                    <label for="start_date">Start Date</label>
                    <input type="date" name="start_date" value="{{ $start }}" class="form-control">
                </div>

                <div class="col-md-4 mb-3 custom-date" style="{{ $filterType == 'custom' ? '' : 'display:none;' }}">
                    <label for="end_date">End Date</label>
                    <input type="date" name="end_date" value="{{ $end }}" class="form-control">
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>


                    {{-- 📦 Inventory Purchase Summary --}}
                    <div class="card mb-4">
                        <div class="card-body table-responsive">
                            <h5>Inventory Purchase Summary</h5>
                            <table class="table table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Category</th>
                                        <th>Total Purchased Qty</th>
                                        <th>Total Purchase Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchaseSummary as $data)
                                    <tr>
                                        <td>{{ $data->category }}</td>
                                        <td>{{ $data->total_purchased }}</td>
                                        <td>{{ number_format($data->total_purchase_amount, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-success text-white">
                                    <tr>
                                        <th>Total</th>
                                        <th>{{ $totalPurchasedQty }}</th>
                                        <th>{{ number_format($totalPurchaseAmount, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    {{-- 📦 Inventory Sale Summary --}}
                    <div class="card mb-4">
                        <div class="card-body table-responsive">
                            <h5>Inventory Sale Summary</h5>
                            <table class="table table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Category</th>
                                        <th>Total Sold Quantity</th>
                                        <th>Total Sales Amount (Rs.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($salesSummary as $item)
                                    <tr>
                                        <td>{{ $item->category }}</td>
                                        <td>{{ $item->total_sold }}</td>
                                        <td>Rs. {{ number_format($item->total_sales, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-success text-white">
                                    <tr>
                                        <th>Total</th>
                                        <th>{{ $totalSoldQty }}</th>
                                        <th>Rs. {{ number_format($totalSalesAmount, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>





                    <div class="card mb-4">
    <div class="card-body table-responsive">
        <h5>Stock Summary (with Profit)</h5>
        <table class="table table-bordered">
            <thead class="bg-light">
                <tr>
                    <th>Category</th>
                    <th>Purchased Qty</th>
                    <th>Investment</th>
                    <th>Sold Qty</th>
                    <th>Sales Revenue</th>
                    <th>Remaining Qty</th>
                    <th>Remaining Amount</th>
                    <th>Profit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categorySummary as $row)
                <tr>
                    <td>{{ $row->category }}</td>
                    <td>{{ $row->purchased }}</td>
                    <td>{{ number_format($row->investment, 2) }}</td>
                    <td>{{ $row->sold }}</td>
                    <td>{{ number_format($row->salesRevenue, 2) }}</td>
                    <td>{{ $row->remaining }}</td>
                    <td>{{ number_format($row->remainingAmount, 2) }}</td>
                    <td>{{ number_format($row->profit, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>



                   {{-- 🧵 Stitching Summary by Status --}}
{{-- 🧵 Stitching Summary by Status --}}
<div class="card mb-4">
    <div class="card-body table-responsive">
        <h5>Stitching Summary</h5>

        @php
            // ✅ Define aliases for statuses
            $statusAliases = [
                'incomplete' => 'On Hold',
                'completed'  => 'Completed',
                'delivered'  => 'Delivered',
            ];
        @endphp

        <table class="table table-bordered tbl-server-info">
            <thead class="bg-light text-uppercase">
                <tr class="ligth ligth-data">
                    <th>Status</th>
                    <th>Total Suits</th>
                    <th>Order Amount (Rs.)</th>
                    <th>Received Amount (Rs.)</th>
                    <th>Previous Amount (Rs.)</th>
                </tr>
            </thead>
            <tbody>
                @foreach (['incomplete', 'completed', 'delivered'] as $status)
                    @php
                        $data = $stitchingSummary[$status] ?? (object)[
                            'total_suits' => 0,
                            'order_amount' => 0,
                            'received_amount' => 0,
                            'balance_amount' => 0,
                            'makhrooz_amount' => 0,
                        ];
                    @endphp
                    <tr>
                        <td>{{ $statusAliases[$status] ?? ucfirst($status) }}</td>
                        <td>{{ $data->total_suits ?? 0 }}</td>
                        <td>Rs. {{ number_format($data->order_amount ?? 0, 2) }}</td>
                        <td>Rs. {{ number_format($data->received_amount ?? 0, 2) }}</td>
                        <td>Rs. {{ number_format($data->makhrooz_amount ?? 0, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-success text-white">
                <tr>
                    <th>Total</th>
                    <th>{{ collect($stitchingSummary)->sum(fn($s) => $s->total_suits ?? 0) }}</th>
                    <th>Rs. {{ number_format(collect($stitchingSummary)->sum(fn($s) => $s->order_amount ?? 0), 2) }}</th>
                    <th>Rs. {{ number_format(collect($stitchingSummary)->sum(fn($s) => $s->received_amount ?? 0), 2) }}</th>
                    <th>Rs. {{ number_format(collect($stitchingSummary)->sum(fn($s) => $s->makhrooz_amount ?? 0), 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

{{-- 💸 Discount Summary (Separate) --}}
<div class="card mb-4">
    <div class="card-body table-responsive">
        <h5>Discount Summary</h5>

        <table class="table table-bordered">
            <thead class="bg-light">
                <tr>
                    <th>Total Discounted Suits</th>
                    <th>Total Discount Amount (Rs.)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $discountedQty }}</td>
                    <td>Rs. {{ number_format($discountSummary, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>




                    {{-- 💸 Expense Summary --}}
                    {{-- 💸 Expense Summary --}}
                    <div class="card mb-4">
                        <div class="card-body table-responsive">
                            <h5>Expense Summary</h5>
                            <table class="table table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Total Expense Entries</th>
                                        <th>Total Expense Amount (Rs.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $expenseSummary->count() }}</td>
                                        <td>Rs. {{ number_format($totalExpenses, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>


                    {{-- 💸 Makhrooz Summary (Simple) --}}
                    <div class="card mb-4">
                        <div class="card-body table-responsive">
                            <h5>Makhrooz Summary</h5>

                            <table class="table table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Total Makhrooz Customers</th>
                                        <th>Total Makhrooz Amount (Rs.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{$totalEntries }}</td>
                                        <td>Rs. {{ number_format($grandTotal, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>


                    {{-- 💰 Net Profit Summary --}}
{{-- 💰 Net Profit Summary --}}
<div class="card mb-4">
    <div class="card-body">
        <h5>Total Sales Summary</h5>
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th>Total Sales</th>
                    <td id="totalSales" data-value="{{ $totalSalesAmount }}">
                        Rs. {{ number_format($totalSalesAmount, 2) }}
                    </td>
                </tr>
                <tr>
                    <th>Total Delivered Stitching Revenue</th>
                    <td id="stitchingReceived" data-value="{{ collect($stitchingSummary)->sum(fn($s) => $s->received_amount ?? 0) }}">
                        Rs. {{ number_format(collect($stitchingSummary)->sum(fn($s) => $s->received_amount ?? 0), 2) }}
                    </td>
                </tr>
                <tr>
                    <th>Total Expenses</th>
                    <td id="totalExpenses" data-value="{{ $totalExpenses }}">
                        Rs. {{ number_format($totalExpenses, 2) }}
                    </td>
                </tr>
                <tr>
                    <th>Total Makhrooz Amount</th>
                    <td id="totalMakhrooz" data-value="{{ $grandTotal }}">
                        Rs. {{ number_format($grandTotal, 2) }}
                    </td>
                </tr>
                <tr class="bg-success text-white">
                    <th>Total Sales Summary (Net Profit)</th>
                    <th id="netProfitDisplay"><strong>Rs. 0.00</strong></th>
                </tr>
            </tbody>
        </table>
    </div>
</div>



                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const totalSales = parseFloat(document.getElementById("totalSales").dataset.value) || 0;
    const stitchingReceived = parseFloat(document.getElementById("stitchingReceived").dataset.value) || 0;
    const totalExpenses = parseFloat(document.getElementById("totalExpenses").dataset.value) || 0;
    const totalMakhrooz = parseFloat(document.getElementById("totalMakhrooz").dataset.value) || 0;

    // ✅ Formula: (Total Sales + Stitching Revenue) - (Expenses + Makhrooz)
    const netProfit = (totalSales + stitchingReceived) - (totalExpenses + totalMakhrooz);

    // ✅ Update display
    document.getElementById("netProfitDisplay").innerHTML = 
        `<strong>Rs. ${netProfit.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</strong>`;
});
</script>


<script>
const ctx = document.getElementById('dashboardPieChart').getContext('2d');

const chart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: [
            @foreach($categories as $cat)
            '{{ $cat }} Sales',
            @endforeach 'Stitching Revenue',
            'Expenses'
        ],
        datasets: [{
            data: [
                @foreach($categories as $cat) {
                    {
                        $salesSummary[$cat] - > total_sales ?? 0
                    }
                },
                @endforeach {
                    {
                        $deliveredRevenue
                    }
                },
                {
                    {
                        $totalExpenses
                    }
                }
            ],
            backgroundColor: [
                '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'
            ],
            borderColor: '#ffffff',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return `${context.label}: Rs. ${Number(context.raw).toLocaleString()}`;
                    }
                }
            }
        }
    }
});

function toggleDateInputs(value) {
    const customInputs = document.querySelectorAll('.custom-date');
    if (value === 'custom') {
        customInputs.forEach(el => el.style.display = '');
    } else {
        customInputs.forEach(el => el.style.display = 'none');
    }
}
</script>

@include('partial.footer')