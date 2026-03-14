
@include('partial.header')

<div class="content-page">
  <div class="container-fluid">
    <div class="row">
      <div class="col-xl-12">
        <div class="card">
          <div class="card-header d-flex justify-content-between">
            <div class="header-title">
              <h4 class="card-title">Add Daily Expenses</h4>
            </div>
          </div>
          <div class="card-body">
            <form action="{{ route('expenses.store') }}" method="POST">
              @csrf

              <div id="expense-container">
    <div class="row mb-3 expense-row">
        <div class="col-md-3">
            <label>Date</label>
            <input type="date" name="expenses[0][date]" class="form-control" required>
        </div>

        {{-- ✅ Show dropdown only if user is ID 1 or branch = admin --}}
        @if(auth()->user()->id == 1 || auth()->user()->branch == 'admin')
            <div class="col-md-3">
                <label>Category Type</label>
                <select name="expenses[0][category_type]" class="form-control" required>
                    <option value="Shop">Shop</option>
                    <option value="Home">Home</option>
                </select>
            </div>
        @endif

        <div class="col-md-4">
            <label>Category</label>
            <input type="text" name="expenses[0][category]" class="form-control" placeholder="e.g. Electric Bill" required>
        </div>

        <div class="col-md-2">
            <label>Amount</label>
            <input type="number" name="expenses[0][amount]" class="form-control" placeholder="e.g. 1000" required>
        </div>

        <div class="col-md-1 d-flex align-items-end">
            <button type="button" class="btn btn-success add-row">+</button>
        </div>
    </div>
</div>


              <button type="submit" class="btn btn-primary mt-3">Save Expenses</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  let rowCount = 1;

document.querySelector('.add-row').addEventListener('click', function () {
    const container = document.getElementById('expense-container');

    const newRow = document.createElement('div');
    newRow.classList.add('row', 'mb-3', 'expense-row');

    newRow.innerHTML = `
        <div class="col-md-3">
            <input type="date" name="expenses[${rowCount}][date]" class="form-control" required>
        </div>

        ${@json(auth()->user()->id == 1 || auth()->user()->branch == 'admin')
            ? `<div class="col-md-3">
                <select name="expenses[${rowCount}][category_type]" class="form-control" required>
                    <option value="Shop">Shop</option>
                    <option value="Home">Home</option>
                </select>
              </div>`
            : ''
        }

        <div class="col-md-4">
            <input type="text" name="expenses[${rowCount}][category]" class="form-control" placeholder="e.g. Rent" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="expenses[${rowCount}][amount]" class="form-control" placeholder="e.g. 5000" required>
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button type="button" class="btn btn-danger remove-row">-</button>
        </div>
    `;

    container.appendChild(newRow);
    rowCount++;

    newRow.querySelector('.remove-row').addEventListener('click', function () {
        newRow.remove();
    });
});


</script>
@include('partial.footer')
