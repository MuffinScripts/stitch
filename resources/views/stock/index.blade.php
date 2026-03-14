@auth

@include('partial.header')

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
{{-- ✅ Filter Form --}}
<div class="card mb-4">
  <div class="card-body">
    <form method="GET" action="{{ route('stock.index') }}" class="row">
      <div class="col-md-4 mb-3">
        <label for="start_date">Start Date</label>
        <input type="date" name="start_date" value="{{ $start }}" class="form-control">
      </div>
      <div class="col-md-4 mb-3">
        <label for="end_date">End Date</label>
        <input type="date" name="end_date" value="{{ $end }}" class="form-control">
      </div>
      <div class="col-md-4 mb-3 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Filter</button>
      </div>
    </form>
  </div>
</div>

            <div class="row mb-4">
                <div class="col-lg-12">
                    <h4 class="mb-0">Stock Summary</h4>
                </div>
            </div>

            {{-- ✅ Category Summary Table --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="card mb-4">
                        <div class="card-body table-responsive">
                            <h5>Stock Summary by Category</h5>
                            <table class="table data-tables table-bordered tbl-server-info mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Category</th>
                                        <th>Purchased Qty</th>
                                        <th>Purchase Amount (PKR)</th>

                                        <th>Sold Qty</th>
                                        <th>Sales Revenue (PKR)</th>
                                        <th>Remaining Qty</th>
                                        <th>Remaining Amount (PKR)</th>
                                        <th>Profit (PKR)</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categorySummary as $summary)
                                        <tr>
                                            <td>{{ $summary['category'] }}</td>
                                            <td>{{ $summary['purchased'] }}</td>
                                            <td>{{ $summary['investment'] }}</td>

                                            <td>{{ $summary['sold'] }}</td>
                                            <td>{{ $summary['salesRevenue'] }}</td>
                                            <td>{{ $summary['remaining'] }}</td>
                                            <td>{{ $summary['remainingAmount'] }}</td>
                                            <td>{{ $summary['profit'] }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ✅ Filter Buttons --}}
            <div class="card mb-4">
                <div class="card-body">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-primary filter-btn" data-category="all">All</button>
                        @foreach($categories as $cat)
                            <button type="button" class="btn btn-outline-primary filter-btn" data-category="{{ $cat }}">{{ $cat }}</button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ✅ Product Table --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="card mb-4">
                        <div class="card-body table-responsive">
                            <h5>Stock Summary by Product</h5>
                            <table class="table data-tables table-bordered tbl-server-info mb-0" id="stock-table">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Category</th>
                                        <th>Product</th>
                                        <th>Product Price (PKR)</th>

                                        <th>Purchased Qty</th>
                                        <th>Purchase Amount (PKR)</th>
                                        <th>Remaining Qty</th>
                                        <th>Remaining Amount (PKR)</th>
                                        <th>Sold Qty</th>
                                        <th>Sales Revenue (PKR)</th>
                                        <th>Profit (PKR)</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $product)
                                        <tr class="product-row" data-category="{{ $product['category'] }}">
                                            <td>{{ $product['category'] }}</td>
                                            <td>{{ $product['product_name'] }}</td>
                                            <td class="product-price"></td>

                                            <td>{{ $product['purchased'] }}</td>
                                            <td>{{ $product['investment'] }}</td>
                                            <td>{{ $product['remaining'] }}</td>
                                            <td>{{ $product['remainingAmount'] }}</td>
                                            <td>{{ $product['sold'] }}</td>
                                            <td>{{ $product['salesRevenue'] }}</td>
                                            <td>{{ $product['profit'] }}</td>

                                        </tr>
                                    @endforeach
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


<script>
    document.querySelectorAll('.filter-btn').forEach(button => {
        button.addEventListener('click', () => {
            const filter = button.getAttribute('data-category');
            document.querySelectorAll('.product-row').forEach(row => {
                if (filter === 'all' || row.getAttribute('data-category') === filter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {

    function calculateProductPrice() {
        document.querySelectorAll("#stock-table tbody tr").forEach(function(row) {
            // ✅ Column order (zero-based):
            // 0 = Category
            // 1 = Product
            // 2 = Product Price (empty cell)
            // 3 = Purchased Qty
            // 4 = Purchase Amount

            const purchasedQty = parseFloat(row.children[3]?.textContent.trim()) || 0;
            const purchaseAmount = parseFloat(row.children[4]?.textContent.trim()) || 0;

            let productPrice = 0;
            if (purchasedQty > 0) {
                productPrice = purchaseAmount / purchasedQty;
            }

            // Format nicely (2 decimals)
            productPrice = productPrice.toFixed(2);

            // Insert into the "Product Price" cell
            const priceCell = row.querySelector(".product-price");
            if (priceCell) {
                priceCell.textContent = productPrice;
            }
        });
    }

    // Run once when page loads
    calculateProductPrice();

    // Recalculate when DataTables redraws (e.g., change entries/page)
    $(document).on('draw.dt', function() {
        calculateProductPrice();
    });
});
</script>


@else
    <script>window.location.href = "{{ route('login') }}";</script>
@endauth
