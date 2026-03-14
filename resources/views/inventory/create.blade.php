@auth
@include('partial.header')

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<div class="content-page">
    <div class="container-fluid add-form-list">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">Purchase Inventory</h4>
                    </div>
                    <div class="card-body">
                        <form id="inventoryForm" method="POST" action="{{ route('inventory.store') }}">
                            @csrf
                            <div class="row">
                                <!-- Category Dropdown -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="categorySelect">Category *</label>
                                        <select name="category" id="categorySelect" data-style="py-0" class="form-control selectpicker" onchange="toggleFields(this.value)" required>
                                            <option value="">Select Category</option>
                                            <option value="Watch">Watch</option>
                                            <option value="Perfume">Perfume</option>
                                            <option value="Button">Button</option>
                                            <option value="Fabric">Fabric</option>
                                            <option value="Cosmetic">Cosmetic</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Product Dropdown -->
                                <div class="col-md-12" id="productNameGroup" style="display: none;">
                                    <div class="form-group">
                                        <label for="productNameSelect">Product Name *</label>
                                        <select name="product_name" id="productNameSelect" class="form-control" required>
    <option value="">-- Select Product --</option>
</select>
                                    </div>
                                </div>

                                <!-- Quantity -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="quantity">Quantity *</label>
                                        <input type="number" step="any" name="quantity" id="quantity" class="form-control" placeholder="Enter Quantity" required>
                                    </div>
                                </div>

                                <!-- Price -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="total_price">Total Price *</label>
                                        <input type="number" name="total_price" id="total_price" class="form-control" placeholder="Enter Price" min="0.01" step="0.01" required>
                                    </div>
                                </div>

                                <!-- Entry Date -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="entry_date">Entry Date *</label>
                                        <input type="date" name="entry_date" id="entry_date" class="form-control" required>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary mr-2">Add Inventory</button>
                                    <button type="reset" class="btn btn-danger">Reset</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partial.footer')

<!-- JavaScript must go after the form and footer -->
<script>
    // Injected Laravel data
    const products = @json($products);
    function toggleFields(category) {
    const productGroup = document.getElementById('productNameGroup');
    const productDropdown = document.getElementById('productNameSelect');

    // Reset dropdown
    productDropdown.innerHTML = '<option value="">-- Select Product --</option>';

    if (['Watch', 'Perfume', 'Fabric','Cosmetic'].includes(category)) {
        productGroup.style.display = 'block';
        productDropdown.required = true; 

        const branchId = {{ auth()->id() }};

        const filtered = products.filter(p => 
            p.category === category && p.branch_id === branchId
        );

        filtered.forEach(product => {
            const option = document.createElement('option');
            option.value = product.name;
            option.textContent = product.name;
            productDropdown.appendChild(option);
        });

        // ✅ Initialize Select2 (with search/autocomplete)
        $('#productNameSelect').select2({
            placeholder: "Search product...",
            allowClear: true,
            width: '100%'
        });

    } else {
        productGroup.style.display = 'none';
        productDropdown.required = false;
        $('#productNameSelect').select2('destroy'); // remove Select2 if not needed
    }
}

    // Quantity type validation
    document.getElementById('inventoryForm').addEventListener('submit', function (e) {
        const category = document.getElementById('categorySelect').value;
        const quantity = document.getElementById('quantity').value;

  // Disallow zero or negative quantity (for all categories)
  if (parseFloat(quantity) <= 0 || isNaN(quantity)) {
        alert('Quantity must be greater than zero.');
        e.preventDefault();
        return false;
    }

    // Integer-only check for selected categories
    if (['Watch', 'Perfume', 'Button'].includes(category)) {
        if (!/^\d+$/.test(quantity)) {
            alert('Quantity must be a whole number for Watch, Perfume, or Button.');
            e.preventDefault();
            return false;
        }
    }
    });


    


document.addEventListener('DOMContentLoaded', function () {
        const dateInput = document.getElementById('entry_date');
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0'); // Month is 0-indexed
        const dd = String(today.getDate()).padStart(2, '0');
        const formattedDate = `${yyyy}-${mm}-${dd}`;

        if (dateInput) {
            dateInput.value = formattedDate;
        }
    });



</script>

@else
    <script>window.location.href = "{{ route('login') }}";</script>
@endauth
