@extends('layoutadmin.main')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Mahasiswa</h3>
    </div>
    <form method="POST" action="{{ route('mahasiswa.update', $mahasiswa) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label for="nim_mahasiswa" class="form-label">NIM</label>
                <input
                    type="number"
                    id="nim_mahasiswa"
                    name="nim_mahasiswa"
                    value="{{ old('nim_mahasiswa', $mahasiswa->nim_mahasiswa) }}"
                    class="form-control @error('nim_mahasiswa') is-invalid @enderror"
                    readonly
                    required
                />
                @error('nim_mahasiswa')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama_mahasiswa" class="form-label">Nama</label>
                <input
                    type="text"
                    id="nama_mahasiswa"
                    name="nama_mahasiswa"
                    value="{{ old('nama_mahasiswa', $mahasiswa->nama_mahasiswa) }}"
                    class="form-control @error('nama_mahasiswa') is-invalid @enderror"
                    maxlength="100"
                    required
                />
                @error('nama_mahasiswa')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="angkatan_mahasiswa" class="form-label">Angkatan</label>
                <input
                    type="number"
                    id="angkatan_mahasiswa"
                    name="angkatan_mahasiswa"
                    value="{{ old('angkatan_mahasiswa', $mahasiswa->angkatan_mahasiswa) }}"
                    class="form-control @error('angkatan_mahasiswa') is-invalid @enderror"
                    min="2000"
                    max="2100"
                    required
                />
                @error('angkatan_mahasiswa')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="kd_prodi" class="form-label">Program Studi</label>
                <select
                    id="kd_prodi"
                    name="kd_prodi"
                    class="form-select @error('kd_prodi') is-invalid @enderror"
                    required
                >
                    <option value="">-- Pilih Program Studi --</option>
                    @foreach ($dataProdi as $item)
                        <option value="{{ $item->kd_prodi }}" {{ old('kd_prodi', $mahasiswa->kd_prodi) == $item->kd_prodi ? 'selected' : '' }}>
                            {{ $item->nama_prodi }}
                        </option>
                    @endforeach
                </select>
                @error('kd_prodi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
@endsection
