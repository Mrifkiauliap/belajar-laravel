@extends("layout")

@section("content")
  <div class="card">
    <div class="card-header">
      <h2>Edit Mahasiswa</h2>
    </div>
    <div class="card-body">
      <form action="{{ route("mahasiswa.update", $mahasiswa->id) }}" method="post">
        @csrf
        @method("put")
        <div class="mb-3">
          <label for="nama_mahasiswa" class="form-label">Nama Mahasiswa</label>
          <input type="text" class="form-control" id="nama_mahasiswa" name="nama_mahasiswa"
            value="{{ old("nama_mahasiswa", $mahasiswa->nama_mahasiswa) }}" required>
        </div>
        <div class="mb-3">
          <label for="nim" class="form-label">NIM</label>
          <input type="text" class="form-control" id="nim" name="nim" value="{{ old("nim", $mahasiswa->nim) }}" required>
        </div>
        <div class="mb-3">
          <label for="semester" class="form-label">Semester</label>
          <input type="text" class="form-control" id="semester" name="semester"
            value="{{ old("semester", $mahasiswa->semester) }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </div>
  </div>
@endsection
