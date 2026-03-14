@auth
@include('partial.header')

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<a href="{{ route('sale_inventory.index') }}">View Sale Inventory List</a>

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid add-form-list">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">Edit Sale Inventory</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('sale_inventory.update', ['sale_inventory' => $sale_inventory->id]) }}">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <!-- Category -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Category *</label>
                                            <input type="hidden" name="category" value="{{ $sale_inventory->category }}">
                                            <input type="text" class="form-control" value="{{ $sale_inventory->category }}" readonly>
                                        </div>
                                    </div>

                                    <!-- Product Name (conditionally shown) -->
                                    <div class="col-md-12" id="productNameGroup" style="display: none;">
                                        <div class="form-group">
                                            <label>Product Name *</label>
                                            <input type="text" name="product_name" id="productNameInput" class="form-control"
                                                   value="{{ $sale_inventory->product_name }}" placeholder="Enter Product Name">
                                        </div>
                                    </div>

                                    <!-- Quantity -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Quantity *</label>
                                            <input value="{{ $sale_inventory->quantity }}" type="number" name="quantity"
                                                   class="form-control" step="any" placeholder="Enter Quantity" required>
                                        </div>
                                    </div>

                                    <!-- Total Price -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Total Price *</label>
                                            <input value="{{ $sale_inventory->total_price }}" type="number" name="total_price"
                                                   class="form-control" step="0.01" placeholder="Enter Price" required>
                                        </div>
                                    </div>

                                    <!-- Sale Date -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Sale Date *</label>
                                            <input type="date" name="sale_date" class="form-control"
                                                   value="{{ $sale_inventory->sale_date }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary mr-2">Update Inventory</button>
                                        <button type="reset" class="btn btn-danger">Reset</button>
                                    </div>
                                </div>
                            </form>
                        </div> <!-- card-body -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partial.footer')

<!-- JS for Conditional Product Name Field -->
<script>
    function toggleProductNameField(category) {
        const productGroup = document.getElementById('productNameGroup');
        const productInput = document.getElementById('productNameInput');

        if (['Watches', 'Perfume', 'Fabric'].includes(category)) {
            productGroup.style.display = 'block';
            productInput.required = true;
        } else {
            productGroup.style.display = 'none';
            productInput.required = false;
            productInput.value = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const category = "{{ $sale_inventory->category }}";
        toggleProductNameField(category); // show/hide on page load
    });
</script>
@else
    <script>window.location.href = "{{ route('login') }}";</script>
@endauth
