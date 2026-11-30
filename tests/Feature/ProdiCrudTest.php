<?php

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('dashboard page loads with counts', function () {
    $prodi = Prodi::create([
        'kd_prodi' => 'D3TI',
        'nama_prodi' => 'D3 Teknik Informatika',
    ]);

    Mahasiswa::create([
        'nim_mahasiswa' => 22030001,
        'nama_mahasiswa' => 'Adeeva Nadia',
        'angkatan_mahasiswa' => 2022,
        'kd_prodi' => $prodi->kd_prodi,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertSee('Data Mahasiswa')
        ->assertSee('Program Studi');
});

test('prodi index, create, store, edit, update, and destroy work', function () {
    $this->get(route('prodi.index'))->assertOk();
    $this->get(route('prodi.create'))->assertOk();

    $this->post(route('prodi.store'), [
        'kd_prodi' => 'D3TI',
        'nama_prodi' => 'D3 Teknik Informatika',
    ])->assertRedirect(route('prodi.index'));

    $this->assertDatabaseHas('prodi', [
        'kd_prodi' => 'D3TI',
        'nama_prodi' => 'D3 Teknik Informatika',
    ]);

    $this->get(route('prodi.index'))
        ->assertOk()
        ->assertSee('D3TI')
        ->assertSee('D3 Teknik Informatika');

    $this->get(route('prodi.edit', 'D3TI'))
        ->assertOk()
        ->assertSee('D3 Teknik Informatika');

    $this->put(route('prodi.update', 'D3TI'), [
        'kd_prodi' => 'D3TI',
        'nama_prodi' => 'D3 Teknik Informatika Unggul',
    ])->assertRedirect(route('prodi.index'));

    $this->assertDatabaseHas('prodi', [
        'kd_prodi' => 'D3TI',
        'nama_prodi' => 'D3 Teknik Informatika Unggul',
    ]);

    $this->delete(route('prodi.destroy', 'D3TI'))
        ->assertRedirect(route('prodi.index'));

    $this->assertDatabaseMissing('prodi', [
        'kd_prodi' => 'D3TI',
    ]);
});

test('prodi cannot be deleted when referenced by mahasiswa', function () {
    $prodi = Prodi::create([
        'kd_prodi' => 'D4RPL',
        'nama_prodi' => 'D4 Rekayasa Perangkat Lunak',
    ]);

    Mahasiswa::create([
        'nim_mahasiswa' => 22030002,
        'nama_mahasiswa' => 'Budi Santoso',
        'angkatan_mahasiswa' => 2022,
        'kd_prodi' => $prodi->kd_prodi,
    ]);

    $this->delete(route('prodi.destroy', $prodi))
        ->assertRedirect(route('prodi.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('prodi', [
        'kd_prodi' => 'D4RPL',
    ]);
});
