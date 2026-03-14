@auth

@include('partial.header')

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">

            {{-- ✅ Filter Form --}}
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('products.index') }}" class="row align-items-end">
                        <div class="col-md-4">
                            <label for="category">Filter by Category:</label>
                            <select name="category" class="form-control" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                @foreach ($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                    {{ ucfirst($cat) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mt-2">
                            <a href="{{ route('products.create') }}" class="btn btn-success w-100">
                                <i class="las la-plus mr-2"></i> Add New Product
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ✅ Product List --}}
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="mb-3">All Products</h4>
                    <div class="table-responsive rounded mb-3">
                        <table class="data-tables table mb-0 tbl-server-info">
                            <thead class="bg-white text-uppercase">
                                <tr class="ligth ligth-data">
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="ligth-body">
                                @forelse ($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->category }}</td>
                                    <td>{{ $product->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="d-flex align-items-center list-action">
                                            <a class="badge badge-info mr-2"
                                                href="{{ route('products.edit', $product->id) }}">
                                                Edit
                                            </a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                                style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="badge bg-danger border-0"
                                                    onclick="return confirm('Are you sure?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">No products found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@include('partial.footer')

@else
<script>
window.location.href = "{{ route('login') }}";
</script>
@endauth