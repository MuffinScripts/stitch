@auth
@include('partial.header')

<div class="content-page">
    <div class="container-fluid add-form-list">

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Borrow Record</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('borrow.update', $borrow->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-4">
                            <label>Date *</label>
                            <input type="date" name="date" class="form-control" value="{{ $borrow->date }}" required>
                        </div>

                        <div class="col-md-4">
                            <label>Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ $borrow->name }}" required>
                        </div>

                        <div class="col-md-4">
                            <label>Phone *</label>
                            <input type="text" name="phone_number" class="form-control" value="{{ $borrow->phone_number }}" required>
                        </div>

                        <div class="col-md-4">
                            <label>Category *</label>
                            <input type="text" name="category" class="form-control" value="{{ $borrow->category }}" required>
                        </div>

                        <div class="col-md-4">
                            <label>Total Amount *</label>
                            <input type="number" name="total_amount" class="form-control" value="{{ $borrow->total_amount }}" required>
                        </div>

                        <div class="col-md-4">
                            <label>Received Amount *</label>
                            <input type="number" name="received_amount" class="form-control" value="{{ $borrow->received_amount }}" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Update</button>
                    <a href="{{ route('borrow.index') }}" class="btn btn-secondary mt-3">Cancel</a>
                </form>
            </div>
        </div>

    </div>
</div>

@include('partial.footer')
@else
<script>window.location.href="{{ route('login') }}";</script>
@endauth
