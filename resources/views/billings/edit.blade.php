@auth
@include('partial.header')

<div class="content-page">
    <div class="container-fluid add-form-list">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">

                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Edit Billing</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('billings.update', $billing->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Date *</label>
                                        <input type="date" name="date" class="form-control"
                                               value="{{ old('date', $billing->date) }}" required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Name *</label>
                                        <input type="text" name="name" class="form-control"
                                               value="{{ old('name', $billing->name) }}" required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Category *</label>
                                        <input type="text" name="category" class="form-control"
                                               value="{{ old('category', $billing->category) }}" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Total Amount *</label>
                                        <input type="number" name="total_amount" class="form-control"
                                               value="{{ old('total_amount', $billing->total_amount) }}" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Received Amount *</label>
                                        <input type="number" name="received_amount" class="form-control"
                                               value="{{ old('received_amount', $billing->received_amount) }}" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mr-2">Update Billing</button>
                            <a href="{{ route('billings.index') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@include('partial.footer')
@else
<script>window.location.href = "{{ route('login') }}";</script>
@endauth
