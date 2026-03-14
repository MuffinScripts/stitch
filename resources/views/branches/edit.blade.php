@include('partial.header')

<div class="content-page">
  <div class="container-fluid">
    <div class="row">
      <div class="col-xl-8 mx-auto">

        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <div class="header-title">
              <h4 class="card-title">Edit Branch</h4>
            </div>
          </div>

          <div class="card-body">
            @if ($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form method="POST" action="{{ route('branches.update', $branch) }}">
              @csrf
              @method('PUT')

              <div class="form-group">
                <label>Branch Name</label>
                <input type="text" name="branch_name" class="form-control" value="{{ old('branch_name', $branch->branch_name) }}" required>
              </div>

              <div class="form-group">
                <label>Manager Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $branch->name) }}" required>
              </div>

              <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $branch->email) }}" required>
              </div>

              <div class="form-group">
                <label>New Password <small class="text-muted">(optional)</small></label>
                <input type="password" name="password" class="form-control">
              </div>

              <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-control">
              </div>

              <button type="submit" class="btn btn-primary mt-3">Update Branch</button>
              <a href="{{ route('branches.index') }}" class="btn btn-secondary mt-3">Cancel</a>
            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
</div>
@include('partial.footer')
