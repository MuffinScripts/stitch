@include('partial.header')

<div class="content-page">
  <div class="container-fluid">
    <div class="row">
      <div class="col-xl-12">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <div class="header-title">
              <h4 class="card-title">Create New Branch</h4>
            </div>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('branches.store') }}">
              @csrf
              <div class="row">

                <div class="form-group col-md-4">
                  <label for="branch_name">Branch Name</label>
                  <input type="text" class="form-control" name="branch_name" id="branch_name" value="{{ old('branch_name') }}" required>
                </div>

                <div class="form-group col-md-4">
                  <label for="name">Manager Name</label>
                  <input type="text" class="form-control" name="name" id="name" value="{{ old('name') }}" required>
                </div>

                <div class="form-group col-md-4">
                  <label for="email">Email</label>
                  <input type="email" class="form-control" name="email" id="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group col-md-4">
                  <label for="password">Password</label>
                  <input type="password" class="form-control" name="password" id="password" required>
                </div>

                <div class="form-group col-md-4">
                  <label for="password_confirmation">Confirm Password</label>
                  <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" required>
                </div>

              </div>

              <button type="submit" class="btn btn-success mt-3">Create Branch</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@include('partial.footer')
