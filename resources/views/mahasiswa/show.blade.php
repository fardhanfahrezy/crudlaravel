@extends('layoutadmin.main')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Mahasiswa</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th style="width: 200px">NIM</th>
                <td>{{ $mahasiswa->nim_mahasiswa }}</td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $mahasiswa->nama_mahasiswa }}</td>
            </tr>
            <tr>
                <th>Angkatan</th>
                <td>{{ $mahasiswa->angkatan_mahasiswa }}</td>
            </tr>
            <tr>
                <th>Program Studi</th>
                <td>{{ $mahasiswa->prodi->nama_prodi ?? '-' }}</td>
            </tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="btn btn-warning">Edit</a>
    </div>
</div>
@endsection
