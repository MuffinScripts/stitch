
<div class="container">
    <h2>Labor List</h2>
    <a href="{{ route('labors.create') }}" class="btn btn-primary mb-3">Add New Labor</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>CNIC</th>
                <th>Skill Type</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($labors as $labor)
                <tr>
                    <td>{{ $labor->name }}</td>
                    <td>{{ $labor->phone }}</td>
                    <td>{{ $labor->cnic }}</td>
                    <td>{{ $labor->skill_type }}</td>
                    <td>
                        <a href="{{ route('labors.edit', $labor->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('labors.destroy', $labor->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this labor?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>