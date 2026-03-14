
<div class="container">
    <h2>Labor Expenses Report</h2>

    <form method="GET" action="{{ route('labor_expenses.report') }}" class="mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-auto">
                <label for="date" class="col-form-label">Select Date:</label>
            </div>
            <div class="col-auto">
                <input type="date" name="date" class="form-control" value="{{ $date }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Show</button>
            </div>
        </div>
    </form>

    @if($expenses->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Labor Name</th>
                    <th>Amount</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                @foreach($expenses as $expense)
                    <tr>
                        <td>{{ $expense->labor->name }}</td>
                        <td>{{ number_format($expense->amount, 2) }}</td>
                        <td>{{ $expense->note }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td><strong>Total</strong></td>
                    <td colspan="2"><strong>{{ number_format($total, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>
    @else
        <p>No expenses recorded for this date.</p>
    @endif
</div>