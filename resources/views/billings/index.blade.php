@auth

@include('partial.header')

<div class="content-page">
    <div class="container-fluid add-form-list">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">

                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Billing Section</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Add Form -->
                        <form method="POST" action="{{ route('billings.store') }}" >
                            @csrf
                            <div class="row">
                               
                            <div class="col-md-4">
    <div class="form-group">
        <label>Date *</label>
        <input type="date" id="billing_date" name="date" class="form-control" value="{{ old('date') }}" required>
    </div>
</div>
   <!-- Auto-fill Branch ID -->


                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Name *</label>
                                        <input type="text" name="name" class="form-control" placeholder="Enter Name" value="{{ old('name') }}" required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Category *</label>
                                        <input type="text" name="category" class="form-control" placeholder="Enter Category" value="{{ old('category') }}" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Total Amount *</label>
                                        <input type="number" name="total_amount" class="form-control" placeholder="Enter Total Amount" value="{{ old('total_amount') }}" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Received Amount *</label>
                                        <input type="number" name="received_amount" class="form-control" placeholder="Enter Received Amount" value="{{ old('received_amount') }}" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mr-2">Add Billing</button>
                            <button type="reset" class="btn btn-danger">Reset</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <!-- Filter Buttons -->
        <div class="row mt-3">
            <div class="col-sm-12">
                <a href="{{ route('billings.index', ['filter' => 'all']) }}" class="btn btn-info">All</a>
                <a href="{{ route('billings.index', ['filter' => 'pending']) }}" class="btn btn-danger">Pending</a>
                <a href="{{ route('billings.index', ['filter' => 'clear']) }}" class="btn btn-success">Clear</a>
            </div>
        </div>

        <!-- Billing Table -->
        <div class="row mt-3">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Billing Records</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0 data-tables">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Total</th>
                                        <th>Received</th>
                                        <th>Pending</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                        <th>Delete</th>

                                    </tr>
                                </thead>
                                <tbody>
    @foreach($billings as $billing)
    <tr>
        <td>{{ $billing->date }}</td>
        <td>{{ $billing->name }}</td>
        <td>{{ $billing->category }}</td>
        <td>{{ $billing->total_amount }}</td>
        <td>{{ $billing->received_amount }}</td>
        <td>{{ $billing->pending_amount }}</td>
        <td>
            @if($billing->status == 'pending')
                <span class="badge badge-warning">Pending</span>
            @else
                <span class="badge badge-success">Clear</span>
            @endif
        </td>
        <td>
            @if($billing->status == 'pending')
                <!-- Partial Clear Form -->
                <form action="{{ route('billings.clear', $billing->id) }}" method="POST" class="d-inline ">
                    @csrf
                    <input type="number" name="received_amount" class="form-control form-control-sm mb-1"
                           placeholder="Enter amount" required>
                    <button type="submit" class="btn btn-success btn-sm">Add Payment</button>
                </form>
            @else
                <span class="text-success">✔ Cleared</span>
            @endif
        </td>
        <td>
    <!-- Edit Button -->
    <a href="{{ route('billings.edit', $billing->id) }}" class="btn btn-info btn-sm">Edit</a>

    <!-- Delete Button -->
    <form action="{{ route('billings.destroy', $billing->id) }}" method="POST" class="d-inline delete-form">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
    </form>
</td>


    </tr>
    @endforeach
</tbody>
<tfoot class="bg-success text-white">
    <tr>
        <th colspan="3" class="text-center">Grand Total:</th>
        <th>{{ $billings->sum('total_amount') }}</th>
        <th>{{ $billings->sum('received_amount') }}</th>
        <th>{{ $billings->sum('pending_amount') }}</th>
        <th colspan="3"></th>
    </tr>
</tfoot>


                            </table>
                        </div> <!-- table responsive -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
    // Select all delete forms
    const deleteForms = document.querySelectorAll('.delete-form');

    deleteForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent immediate submit

            // Ask for password
            let password = prompt("Enter password to delete this entry:");

            if (password === "done") {
                // Password correct, submit the form
                form.submit();
            } else {
                alert("Incorrect password! Deletion cancelled.");
            }
        });
    });
});

    document.addEventListener("DOMContentLoaded", function () {
        let today = new Date();
        let day = ("0" + today.getDate()).slice(-2);
        let month = ("0" + (today.getMonth() + 1)).slice(-2);
        let year = today.getFullYear();

        let currentDate = year + "-" + month + "-" + day;
        document.getElementById("billing_date").value = currentDate;
    });
    
</script>

@include('partial.footer')
@else
<script>window.location.href = "{{ route('login') }}";</script>
@endauth
