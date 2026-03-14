@auth
@include('partial.header')

<div class="content-page">
  <div class="container-fluid">
    <div class="row">
      <div class="col-xl-12">
        <div class="card">
          <div class="card-header d-flex justify-content-between">
            <div class="header-title">
              <h4 class="card-title">Sell Inventory (Multiple Entries)</h4>
            </div>
          </div>

          <div class="card-body">
            <form id="sellForm" method="POST" action="{{ route('sale_inventory.store') }}">
              @csrf

              <div id="sales-container">
                <!-- 🔹 Initial Row -->
                <div class="row mb-3 sale-row border rounded p-2">
                  <div class="col-md-2">
                    <label>Category *</label>
                    <select name="sales[0][category]" class="form-control category-select " required>
                      <option value="">Select Category</option>
                      <option value="Watch">Watch</option>
                      <option value="Perfume">Perfume</option>
                      <option value="Fabric">Fabric</option>
                      <option value="Button">Button</option>
                      <option value="Cosmetic">Cosmetic</option>
                    </select>
                  </div>

                  <div class="col-md-3 product-col">
                    <label>Product Name *</label>
                    <select name="sales[0][product_name]" class="form-control product-select">
                      <option value="">-- Select Product --</option>
                    </select>
                  </div>

                  <div class="col-md-2">
                    <label>Quantity *</label>
                    <input type="number" step="any" name="sales[0][quantity]" class="form-control quantity-input" placeholder="Enter Quantity" required>
                    <small class="text-danger stock-warning d-none"></small>
                  </div>

                  <div class="col-md-2">
                    <label>Total Price *</label>
                    <input type="number" name="sales[0][total_price]" class="form-control" placeholder="Enter Price" min="0.01" step="0.01" required>
                  </div>

                  <div class="col-md-2">
                    <label>Sell Date *</label>
                    <input type="date" name="sales[0][sale_date]" class="form-control sale-date" required>
                  </div>

                  <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-success add-row">+</button>
                  </div>
                </div>
              </div>

              <button type="submit" class="btn btn-primary mt-3">Save All Sales</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@include('partial.footer')

<script>
const products = @json($products);
const availableStock = @json($stocks);
const branchId = {{ auth()->id() }};
let rowCount = 1;

// ✅ Initialize date fields with today’s date
function setTodayDate(row) {
  const dateInput = row.querySelector('.sale-date');
  const today = new Date().toISOString().split('T')[0];
  dateInput.value = today;
}

// ✅ Toggle visibility of Product field for "Button" category
function toggleProductField(row, category) {
  const productCol = row.querySelector('.product-col');
  const productSelect = productCol.querySelector('.product-select');

  if (category === 'Button') {
    productCol.style.display = 'none';
    productSelect.removeAttribute('required');
    productSelect.value = '';
  } else {
    productCol.style.display = '';
    productSelect.setAttribute('required', true);
  }
}

// ✅ Update product dropdown based on category
function updateProducts(row, category) {
  const productSelect = row.querySelector('.product-select');
  productSelect.innerHTML = '<option value="">-- Select Product --</option>';

  const filtered = products.filter(p => p.category === category && p.branch_id === branchId);
  filtered.forEach(product => {
    const option = document.createElement('option');
    option.value = product.name;
    option.textContent = product.name;
    productSelect.appendChild(option);
  });

  // Apply Select2 for searchable dropdown
  $(productSelect).select2({
    placeholder: "Search product...",
    allowClear: true,
    width: '100%'
  });
}

// ✅ Live stock + quantity validation
function attachLiveValidation(row) {
  const categorySelect = row.querySelector('.category-select');
  const productSelect = row.querySelector('.product-select');
  const qtyInput = row.querySelector('.quantity-input');
  const warning = row.querySelector('.stock-warning');

  function validateStock() {
    const category = categorySelect.value;
    const productName = productSelect.value;
    const qty = parseFloat(qtyInput.value) || 0;

    const key = category + '||' + productName;
    const currentStock = parseFloat(availableStock[key] ?? 0);

    // Skip warning if "Button" (no product)
    if (category === 'Button') {
      warning.classList.add('d-none');
      return;
    }

    if (!category || !productName || qty <= 0) {
      warning.classList.add('d-none');
      return;
    }

    if (qty > currentStock) {
      warning.textContent = `⚠️ Only ${currentStock} in stock.`;
      warning.classList.remove('d-none');
    } else {
      warning.classList.add('d-none');
    }

    // Integer validation for certain categories
    if (['Watch', 'Perfume', 'Button'].includes(category)) {
      if (!/^\d+$/.test(qtyInput.value)) {
        warning.textContent = `⚠️ Quantity must be a whole number for ${category}.`;
        warning.classList.remove('d-none');
      }
    }
  }

  qtyInput.addEventListener('input', validateStock);
  productSelect.addEventListener('change', validateStock);
  categorySelect.addEventListener('change', validateStock);
}

// ✅ Add new sale row
document.addEventListener('click', function(e) {
  if (e.target.classList.contains('add-row')) {
    const container = document.getElementById('sales-container');
    const newRow = document.createElement('div');
    newRow.classList.add('row', 'mb-3', 'sale-row', 'border', 'rounded', 'p-2');

    newRow.innerHTML = `
      <div class="col-md-2">
        <select name="sales[${rowCount}][category]" class="form-control category-select" required>
          <option value="">Select Category</option>
          <option value="Watch">Watch</option>
          <option value="Perfume">Perfume</option>
          <option value="Fabric">Fabric</option>
          <option value="Button">Button</option>
          <option value="Cosmetic">Cosmetic</option>
        </select>
      </div>
      <div class="col-md-3 product-col">
        <select name="sales[${rowCount}][product_name]" class="form-control product-select" required>
          <option value="">-- Select Product --</option>
        </select>
      </div>
      <div class="col-md-2">
        <input type="number" step="any" name="sales[${rowCount}][quantity]" class="form-control quantity-input" placeholder="Enter Quantity" required>
        <small class="text-danger stock-warning d-none"></small>
      </div>
      <div class="col-md-2">
        <input type="number" name="sales[${rowCount}][total_price]" class="form-control" placeholder="Enter Price" min="0.01" step="0.01" required>
      </div>
      <div class="col-md-2">
        <input type="date" name="sales[${rowCount}][sale_date]" class="form-control sale-date" required>
      </div>
      <div class="col-md-1 d-flex align-items-end">
        <button type="button" class="btn btn-danger remove-row">-</button>
      </div>
    `;

    container.appendChild(newRow);
    setTodayDate(newRow);
    attachLiveValidation(newRow);

    const categorySelect = newRow.querySelector('.category-select');
    categorySelect.addEventListener('change', function() {
      toggleProductField(newRow, this.value);
      updateProducts(newRow, this.value);
    });

    rowCount++;
  }

  // ✅ Remove sale row
  if (e.target.classList.contains('remove-row')) {
    e.target.closest('.sale-row').remove();
  }
});

// ✅ Initialize first row
document.addEventListener('DOMContentLoaded', function() {
  const firstRow = document.querySelector('.sale-row');
  setTodayDate(firstRow);
  attachLiveValidation(firstRow);

  const categorySelect = firstRow.querySelector('.category-select');
  categorySelect.addEventListener('change', function() {
    toggleProductField(firstRow, this.value);
    updateProducts(firstRow, this.value);
  });
});

document.getElementById('sellForm').addEventListener('submit', function(e) {
  const allRows = document.querySelectorAll('.sale-row');
  let valid = true;

  // Loop through each sale row and check if quantity exceeds stock
  allRows.forEach(function(row) {
    const qtyInput = row.querySelector('.quantity-input');
    const categorySelect = row.querySelector('.category-select');
    const productSelect = row.querySelector('.product-select');
    
    const category = categorySelect.value;
    const productName = productSelect.value;
    const qty = parseFloat(qtyInput.value) || 0;

    const key = category + '||' + productName;
    const currentStock = parseFloat(availableStock[key] ?? 0);

    // If quantity exceeds stock, prevent submission and show an alert
    if (category !== 'Button' && qty > currentStock) {
      valid = false;
      alert(`You are trying to sell ${qty} units of ${productName}, but only ${currentStock} are available in stock. Please reduce the quantity.`);
    }
  });

  // Prevent form submission if any invalid quantity is found
  if (!valid) {
    e.preventDefault(); // Stop the form from submitting
  }
});

</script>

@else
<script>
    
    
window.location.href = "{{ route('login') }}";
</script>
@endauth
