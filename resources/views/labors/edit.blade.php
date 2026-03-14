
<div class="container">
    <h2>Edit Labor</h2>

    <form action="{{ route('labors.update', $labor->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $labor->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Phone</label>
    <input type="text" name="phone" class="form-control" value="{{ old('phone', $labor->phone ?? '') }}">
</div>

<div class="mb-3">
    <label>CNIC</label>
    <input type="text" name="cnic" class="form-control" value="{{ old('cnic', $labor->cnic ?? '') }}">
</div>

<div class="mb-3">
    <label>Skill Type</label>
    <input type="text" name="skill_type" class="form-control" value="{{ old('skill_type', $labor->skill_type ?? '') }}">
</div>

<button type="submit" class="btn btn-success">Save</button>
    </form>
</div>