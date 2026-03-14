@include('partial.header')

<div class="content-page">
  <div class="container-fluid">
    <div class="row">
      <div class="col-xl-12">

        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <div class="header-title">
              <h4 class="card-title">All Branches</h4>
            </div>
            <a href="{{ route('branches.create') }}" class="btn btn-primary">+ Add New Branch</a>
          </div>

          <div class="card-body">
            @if (session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
              <table class="table table-bordered">
                <thead class="thead-light">
                  <tr>
                    <th>Branch Name</th>
                    <th>Manager Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($branches as $branch)
                    <tr>
                      <td>{{ $branch->branch_name }}</td>
                      <td>{{ $branch->name }}</td>
                      <td>{{ $branch->email }}</td>
                      <td>
                      <div class="d-flex flex-wrap gap-1 justify-content-center">

                        <a href="{{ route('branches.edit', $branch) }}" class="btn btn-sm btn-info mr-2">Edit</a>

                        <form action="{{ route('branches.destroy', $branch) }}" method="POST" style="display:inline-block;" onsubmit="return confirmDelete(event)">

                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-danger mr-2" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                        </div>

                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="4" class="text-center">No branches yet.</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div> <!-- /.table-responsive -->

          </div> <!-- /.card-body -->
        </div> <!-- /.card -->

      </div>
    </div>
  </div>
</div>

<script>
function confirmDelete(event) {
    event.preventDefault(); // Stop form submission

    let password = prompt("Enter password to delete this branch:");

    if (password === null) {
        // User pressed Cancel
        return false;
    }

    if (password === "done") {
        // Correct passwodrd → submit form
        event.target.submit();
    } else {
        alert("Incorrect password. Branch not deleted.");
        return false;
    }
}
</script>

@include('partial.footer')
