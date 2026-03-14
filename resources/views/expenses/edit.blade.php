
@include('partial.header')

<div class="content-page">
  <div class="container-fluid">
    <div class="row">
      <div class="col-xl-12">
        <div class="card">
          <div class="card-header d-flex justify-content-between">
            <div class="header-title">
              <h4 class="card-title">Expenses</h4>
            </div>
          </div>
          <div class="card-body">
          <form method="POST" action="{{ route('expenses.update', $expense->id) }}">
                                @csrf
                                @method('PUT')

              <div id="expense-container">
                <div class="row mb-3 expense-row">
                  <div class="col-md-3">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" value="{{ old('date', $expense->date) }}" required>
                  </div>
                  <div class="col-md-5">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control" placeholder="e.g. Electric Bill" value="{{ old('category', $expense->category) }}" required>
                  </div>
                  <div class="col-md-3">
                    <label>Amount</label>
                    <input type="number" name="amount" class="form-control" placeholder="e.g. 1000" value="{{ old('amount', $expense->amount) }}" required>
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


@include('partial.footer')
