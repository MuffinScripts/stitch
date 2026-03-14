@include('partial.header')

<div class="content-page">
  <div class="container-fluid">

    {{-- Filter + Create --}}
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <form method="GET" action="{{ route('expenses.index') }}" class="form-row">
          
          {{-- Start Date --}}
          <div class="form-group col-md-3">
            <label for="start_date">Start Date</label>
            <input type="date" id="start_date" name="start_date" 
                   value="{{ request('start_date') }}" 
                   class="form-control">
          </div>

          {{-- End Date --}}
          <div class="form-group col-md-3">
            <label for="end_date">End Date</label>
            <input type="date" id="end_date" name="end_date" 
                   value="{{ request('end_date') }}" 
                   class="form-control">
          </div>



          {{-- Search Button --}}
          <div class="form-group col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary btn-block">Search</button>
          </div>

          {{-- Create Button --}}
          <div class="form-group col-md-3 d-flex align-items-end">
            <a href="{{ route('expenses.create') }}" class="btn btn-success btn-block">
              <i class="las la-plus mr-1"></i> Create Expense
            </a>
          </div>

        </form>
      </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    @endif

    {{-- Expense Table --}}
    @if($expenses->count())
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h4 class="mb-3 font-weight-bold">Expense Records</h5>

        {{-- Quick Filter Buttons for Admin --}}
        @if(auth()->user()->id == 1 || auth()->user()->branch == 'admin')
        <div class="mb-3">
          <button class="btn btn-secondary filter-btn active" data-type="all">All</button>
          <button class="btn btn-secondary filter-btn" data-type="shop">Shop</button>
          <button class="btn btn-secondary filter-btn" data-type="home">Home</button>
        </div>
        @endif

        <div class="table-responsive">
          <table class="table table-bordered table-hover table-striped mb-0 data-tables" style="width:100%;">
            <thead style="background-color:#f8f9fa; text-transform:uppercase;">
              <tr>
                                                        <th>#</th>

                <th>Date</th>
                <th>Category</th>
                @if(auth()->user()->id == 1 || auth()->user()->branch == 'admin')
                  <th>Category Type</th>
                @endif
                <th>Amount (Rs.)</th>
                <th style="display:none;">Created</th>

                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
@foreach($expenses as $expense)
<tr class="expense-row" 
    data-type="{{ strtolower($expense->category_type ?? 'none') }}" 
    data-amount="{{ $expense->amount }}">
                                            <td>{{ $loop->iteration }}</td>

    <td>{{ \Carbon\Carbon::parse($expense->date)->format('d M Y') }}</td>
    <td>{{ $expense->category }}</td>
    @if(auth()->user()->id == 1 || auth()->user()->branch == 'admin')
      <td>{{ ucfirst(strtolower($expense->category_type ?? 'N/A')) }}</td>
    @endif
    <td>Rs. {{ number_format($expense->amount, 2) }}</td>
    <td style="display:none;">{{ $expense->created_at }}</td>

    <td>
        <div class="d-flex flex-wrap gap-1 justify-content-center" role="group">
          <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-sm btn-info mr-2">Edit</a>
          <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this expense?');">
            @csrf
            @method('DELETE')
            <button type="submit"  class="btn btn-sm btn-danger mr-2" >Delete</button>
          </form>
        </div>
    </td>
</tr>
@endforeach
            </tbody>
          </table>
        </div>

        <p id="total-display" class="mt-3 font-weight-bold text-right">
  Total: Rs. {{ number_format($expenses->sum('amount'), 2) }}
</p><script>
$('.data-tables').DataTable({
    order: [[0, 'desc']] // or correct index
});
</script>

<script>
document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const type = (btn.getAttribute('data-type') || '').toLowerCase();

    let total = 0;

    document.querySelectorAll('.expense-row').forEach(row => {
      const rowType = (row.getAttribute('data-type') || '').toLowerCase();
      const amount = parseFloat(row.getAttribute('data-amount'));

      if (type === 'all' || rowType === type) {
        row.style.display = '';
        total += amount;
      } else {
        row.style.display = 'none';
      }
    });

    document.getElementById('total-display').innerText = `Total: Rs. ${total.toFixed(2)}`;

    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });
});
</script>
      </div>
    </div>
    @else
      <div class="alert alert-info">No expense records found for the selected filters.</div>
    @endif

  </div>
</div>

{{-- Client-side Filter --}}
<script>
document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const type = (btn.getAttribute('data-type') || '').toLowerCase();

    // Show/hide rows
    document.querySelectorAll('.expense-row').forEach(row => {
      const rowType = (row.getAttribute('data-type') || '').toLowerCase();
      row.style.display = (type === 'all' || rowType === type) ? '' : 'none';
    });

    // Highlight active button
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });
});
</script>

<style>
/* Highlight active filter button */
.filter-btn.active {
  background-color: #007bff;
  color: white;
}
</style>

@include('partial.footer')
