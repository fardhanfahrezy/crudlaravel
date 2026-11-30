@extends('layoutadmin.main')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Program Studi</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th style="width: 200px">Kode Prodi</th>
                <td>{{ $prodi->kd_prodi }}</td>
            </tr>
            <tr>
                <th>Nama Program Studi</th>
                <td>{{ $prodi->nama_prodi }}</td>
            </tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('prodi.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('prodi.edit', $prodi) }}" class="btn btn-warning">Edit</a>
    </div>
</div>
@endsection
