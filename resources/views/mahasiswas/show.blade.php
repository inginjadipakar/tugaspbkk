<!DOCTYPE html>
<html>
<head>
    <title>Detail Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Detail Mahasiswa</h3>
            <a href="{{ route('mahasiswas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><b>NIM: </b>{{$mahasiswa->nim}}</li>
                <li class="list-group-item"><b>Nama: </b>{{$mahasiswa->nama}}</li>
                <li class="list-group-item"><b>Kelas: </b>{{$mahasiswa->kelas ? $mahasiswa->kelas->nama_kelas : 'Belum ada kelas'}}</li>
                <li class="list-group-item"><b>Jurusan: </b>{{$mahasiswa->jurusan}}</li>
                <li class="list-group-item"><b>Tahun Angkatan: </b>{{$mahasiswa->tahun_angkatan}}</li>
                <li class="list-group-item"><b>Alamat: </b>{{$mahasiswa->mahasiswaDetail ? $mahasiswa->mahasiswaDetail->alamat : '-'}}</li>
                <li class="list-group-item"><b>No HP: </b>{{$mahasiswa->mahasiswaDetail ? $mahasiswa->mahasiswaDetail->no_hp : '-'}}</li>
                <li class="list-group-item">
                    <b>Mata Kuliah:</b>
                    <ul>
                        @foreach($mahasiswa->mataKuliahs as $matkul)
                            <li>{{ $matkul->nama_matkul }} ({{ $matkul->pivot->nilai }})</li>
                        @endforeach
                    </ul>
                </li>
            </ul>
        </div>
        <a class="btn btn-success mt-3" href="{{ route('mahasiswas.index') }}">Kembali</a>
    </div>
</body>
</html>
