@auth
@include('partial.header')

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<a href="{{ route('inventory.index') }}">View Inventory List</a>

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid add-form-list">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">Edit Inventory</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('inventory.update', ['inventory' => $inventory->id]) }}">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <!-- Category -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Category *</label>
                                            <input type="hidden" name="category" value="{{ $inventory->category }}">
<input type="text" class="form-control" value="{{ $inventory->category }}" readonly>

                                        </div>
                                    </div>

                                    <!-- Product Name (conditional) -->
                                    <div class="col-md-12" id="productNameGroup" style="display: none;">
                                        <div class="form-group">
                                            <label>Product Name *</label>
                                            <input type="text" name="product_name" id="productNameInput" class="form-control"
                                                value="{{ $inventory->product_name }}" placeholder="Enter Product Name">
                                        </div>
                                    </div>

                                    <!-- Quantity -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Quantity *</label>
                                            <input value="{{ $inventory->quantity }}" type="number" name="quantity" class="form-control"
                                                step="any" placeholder="Enter Quantity" required>
                                        </div>
                                    </div>

                                    <!-- Total Price -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Total Price *</label>
                                            <input value="{{ $inventory->total_price }}" type="number" step="0.01"
                                                name="total_price" class="form-control" placeholder="Enter Price" required>
                                        </div>
                                    </div>

                                    <!-- Entry Date -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Entry Date *</label>
                                            <input type="date" name="entry_date" value="{{ $inventory->entry_date }}"
                                                class="form-control" required>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary mr-2">Update Inventory</button>
                                <button type="reset" class="btn btn-danger">Reset</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@include('partial.footer')

<!-- JS: toggle product name field -->
<script>
    function toggleProductNameField(category) {
        const productGroup = document.getElementById('productNameGroup');
        const productInput = document.getElementById('productNameInput');

        if (['Watches', 'Fabric', 'Perfume'].includes(category)) {
            productGroup.style.display = 'block';
            productInput.required = true;
        } else {
            productGroup.style.display = 'none';
            productInput.required = false;
            productInput.value = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const categorySelect = document.getElementById('categorySelect');
        toggleProductNameField(categorySelect.value); // on load

        categorySelect.addEventListener('change', function () {
            toggleProductNameField(this.value); // on change
        });
    });
</script>
@else
    <script>window.location.href = "{{ route('login') }}";</script>
@endauth
