
<div class="container">
    <h2>Labor Daily Expenses</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('labor_expenses.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="expense_date" class="form-label">Select Date</label>
            <input type="date" name="expense_date" class="form-control" required>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Labor Name</th>
                    <th>Amount</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                @foreach($labors as $labor)
                    <tr>
                        <td>
                            {{ $labor->name }}
                            <input type="hidden" name="labors[{{ $loop->index }}][id]" value="{{ $labor->id }}">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="labors[{{ $loop->index }}][amount]" class="form-control">
                        </td>
                        <td>
                            <input type="text" name="labors[{{ $loop->index }}][note]" class="form-control">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit" class="btn btn-success">Submit Expenses</button>
    </form>
</div>