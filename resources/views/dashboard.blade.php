@extends('layoutadmin.main')

@section('content')
<div class="row">
    <div class="col-lg-6 col-12">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3>{{ $totalMahasiswa ?? 0 }}</h3>
                <p>Data Mahasiswa</p>
            </div>
            <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4.5 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM14.25 8.625a3.375 3.375 0 116.75 0 3.375 3.375 0 01-6.75 0zM1.5 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM17.25 19.128l-.001.144a2.25 2.25 0 01-.233.96 10.088 10.088 0 005.06-1.01.75.75 0 00.42-.643 4.875 4.875 0 00-6.957-4.611 8.586 8.586 0 011.71 5.157v.003z" />
            </svg>
            <a href="{{ route('mahasiswa.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Kelola Mahasiswa <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3>{{ $totalProdi ?? 0 }}</h3>
                <p>Program Studi</p>
            </div>
            <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M11.7 2.805a.75.75 0 01.6 0A60.65 60.65 0 0122.83 8.72a.75.75 0 01-.231 1.337 49.949 49.949 0 00-9.902 3.912l-.003.002-.34.18a.75.75 0 01-.707 0A50.009 50.009 0 007.5 12.174v-.224c0-.131.067-.248.172-.311a54.614 54.614 0 014.653-2.52.75.75 0 00-.65-1.352 56.129 56.129 0 00-4.78 2.589 1.858 1.858 0 00-.859 1.228 49.803 49.803 0 00-4.634-1.527.75.75 0 01-.231-1.337A60.653 60.653 0 0111.7 2.805z" />
                <path d="M13.06 15.473a48.45 48.45 0 017.666-3.282c.134 1.414.22 2.843.255 4.285a.75.75 0 01-.46.71 47.878 47.878 0 00-8.105 4.342.75.75 0 01-.832 0 47.877 47.877 0 00-8.104-4.342.75.75 0 01-.461-.71c.035-1.442.121-2.87.255-4.286A48.4 48.4 0 016 13.18V16a.75.75 0 00.416.671c1.737.868 3.553 1.478 5.424 1.815a.75.75 0 00.28 0c.316-.057.63-.123.94-.199v-2.814z" />
            </svg>
            <a href="{{ route('prodi.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Kelola Program Studi <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Selamat Datang</h3>
    </div>
    <div class="card-body">
        <p class="mb-0">
            Aplikasi CRUD Laravel dengan AdminLTE 4 untuk mengelola data <strong>Mahasiswa</strong> dan <strong>Program Studi</strong>.
        </p>
    </div>
</div>
@endsection
