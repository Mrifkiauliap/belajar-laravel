@extends("layout")

@section("content")
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Mahasiswa</h2>
    <a href="{{ route("mahasiswa.create") }}" class="btn btn-primary">Tambah Mahasiswa</a>
  </div>
  <table class="table table-striped">
    <thead>
      <tr>
        <th>Nama</th>
        <th>NIM</th>
        <th>Semester</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($mahasiswas as $item)
        <tr>
          <td>{{ $item->nama_mahasiswa }}</td>
          <td>{{ $item->nim }}</td>
          <td>{{ $item->semester }}</td>
          <td>
            <a href="{{ route("mahasiswa.edit", $item->id) }}" class="btn btn-primary">Edit</a>
            <form action="{{ route("mahasiswa.destroy", $item->id) }}" method="post" class="d-inline">
              @csrf
              @method("delete")
              <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endsection
