@extends('layoutadmin.main')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Program Studi</h3>
    </div>
    <form method="POST" action="{{ route('prodi.update', $prodi) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label for="kd_prodi" class="form-label">Kode Prodi</label>
                <input
                    type="text"
                    id="kd_prodi"
                    name="kd_prodi"
                    value="{{ old('kd_prodi', $prodi->kd_prodi) }}"
                    class="form-control @error('kd_prodi') is-invalid @enderror"
                    maxlength="5"
                    readonly
                    required
                />
                @error('kd_prodi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama_prodi" class="form-label">Nama Program Studi</label>
                <input
                    type="text"
                    id="nama_prodi"
                    name="nama_prodi"
                    value="{{ old('nama_prodi', $prodi->nama_prodi) }}"
                    class="form-control @error('nama_prodi') is-invalid @enderror"
                    maxlength="100"
                    required
                />
                @error('nama_prodi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('prodi.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
@endsection
