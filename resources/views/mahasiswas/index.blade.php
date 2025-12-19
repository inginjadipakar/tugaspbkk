<!DOCTYPE html>
<html>
<head>
    <title>Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2>Data Mahasiswa</h2>
        </div>
        <div class="col-md-6 text-end">
             <form action="{{ route('mahasiswas.index') }}" method="GET" class="d-inline-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Cari Mahasiswa..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-primary me-2">Cari</button>
                <a href="{{ route('mahasiswas.create') }}" class="btn btn-primary">Tambah Mahasiswa</a>
            </form>
        </div>
    </div>
    
    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            {{ $message }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nim</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Tahun Angkatan</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mahasiswas as $mahasiswa)
            <tr>
                <td>{{ $mahasiswa->nim }}</td>
                <td>{{ $mahasiswa->nama }}</td>
                <td>{{ $mahasiswa->kelas ? $mahasiswa->kelas->nama_kelas : 'Belum ada kelas' }}</td>
                <td>{{ $mahasiswa->jurusan }}</td>
                <td>{{ $mahasiswa->tahun_angkatan }}</td>
                <td>
                    <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('mahasiswas.destroy', $mahasiswa->id) }}" method="POST">
                        <a href="{{ route('mahasiswas.show', $mahasiswa->id) }}" class="btn btn-sm btn-info">Show</a>
                        <a href="{{ route('mahasiswas.edit', $mahasiswa->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
                <tr><td colspan="5" class="text-center">Data tidak tersedia!</td></tr>
            @endforelse
        </tbody>
    </table>
    
    {{ $mahasiswas->links() }}
</body>
</html>
