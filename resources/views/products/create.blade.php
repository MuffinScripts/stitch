@auth

@include('partial.header')

<div class="content-page">
    <div class="container-fluid add-form-list">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">

                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Add Product</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('products.store') }}">
                            @csrf

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Product Name *</label>
                                        <input type="text" name="name" class="form-control" placeholder="Enter Product Name" value="{{ old('name') }}" required>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Category *</label>
                                        <select name="category" class="selectpicker form-control" data-style="py-0" required>
                                            <option value="">-- Select Category --</option>
                                            <option value="Watch" {{ old('category') == 'Watch' ? 'selected' : '' }}>Watch</option>
                                            <option value="Perfume" {{ old('category') == 'Perfume' ? 'selected' : '' }}>Perfume</option>
                                            <option value="Fabric" {{ old(key: 'category') == 'Fabric' ? 'selected' : '' }}>Fabric</option>
                                            <option value="Cosmetic" {{ old(key: 'category') == 'Cosmetic' ? 'selected' : '' }}>Cosmetic</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mr-2">Add Product</button>
                            <button type="reset" class="btn btn-danger">Reset</button>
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
