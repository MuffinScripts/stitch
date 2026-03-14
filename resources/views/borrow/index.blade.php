@auth
@include('partial.header')

<div class="content-page">
    <div class="container-fluid add-form-list">

        <!-- Add Borrow Form -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Add Borrow Record</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('borrow.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <label>Date *</label>
                            <input type="date" id="borrow_date" name="date" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label>Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label>Phone *</label>
                            <input type="text" name="phone_number" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label>Category *</label>
                            <input type="text" name="category" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label>Total Amount *</label>
                            <input type="number" name="total_amount" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label>Received Amount *</label>
                            <input type="number" name="received_amount" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Save</button>
                </form>
            </div>
        </div>

        <!-- Filter Buttons -->
        <div class="mt-3">
            <a href="{{ route('borrow.index', ['filter' => 'all']) }}" class="btn btn-info">All</a>
            <a href="{{ route('borrow.index', ['filter' => 'pending']) }}" class="btn btn-danger">Pending</a>
            <a href="{{ route('borrow.index', ['filter' => 'clear']) }}" class="btn btn-success">Cleared</a>
        </div>

        <!-- Borrow Records Table -->
        <div class="card mt-3">
            <div class="card-header">
                <h4 class="card-title">Borrow Records</h4>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered  data-tables">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Category</th>
                            <th>Total</th>
                            <th>Received</th>
                            <th>Pending</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowAmounts as $borrow)
                            <tr>
                                <td>{{ $borrow->date }}</td>
                                <td>{{ $borrow->name }}</td>
                                <td>{{ $borrow->phone_number }}</td>
                                <td>{{ $borrow->category }}</td>
                                <td>{{ $borrow->total_amount }}</td>
                                <td>{{ $borrow->received_amount }}</td>
                                <td>{{ $borrow->pending_amount }}</td>
                                <td>
                                    @if($borrow->status == 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @else
                                        <span class="badge badge-success">Cleared</span>
                                    @endif
                                </td>
                                <td>
                                    @if($borrow->status == 'pending')
                                        <form action="{{ route('borrow.clear', $borrow->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="number" name="received_amount" placeholder="Add payment" class="form-control form-control-sm mb-1" required>
                                            <button class="btn btn-success btn-sm">Add Payment</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('borrow.edit', $borrow->id) }}" class="btn btn-info btn-sm">Edit</a>
                                    <form action="{{ route('borrow.delete', $borrow->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9">No records found</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-success text-white">
                <tr>
                    <th colspan="4" class="text-center">Grand Total:</th>
                    <th>{{ $borrowAmounts->sum('total_amount') }}</th>
                    <th>{{ $borrowAmounts->sum('received_amount') }}</th>
                    <th>{{ $borrowAmounts->sum('pending_amount') }}</th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let today = new Date();
    let d = today.getFullYear()+"-"+("0"+(today.getMonth()+1)).slice(-2)+"-"+("0"+today.getDate()).slice(-2);
    document.getElementById("borrow_date").value = d;
});
</script>

@include('partial.footer')
@else
<script>window.location.href="{{ route('login') }}";</script>
@endauth
