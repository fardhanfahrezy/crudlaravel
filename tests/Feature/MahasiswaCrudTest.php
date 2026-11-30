<?php

use App\Models\Prodi;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('mahasiswa index, create, store, edit, update, and destroy work', function () {
    $prodi = Prodi::create([
        'kd_prodi' => 'D3TI',
        'nama_prodi' => 'D3 Teknik Informatika',
    ]);

    $this->get(route('mahasiswa.index'))->assertOk();
    $this->get(route('mahasiswa.create'))
        ->assertOk()
        ->assertSee('D3 Teknik Informatika');

    $this->post(route('mahasiswa.store'), [
        'nim_mahasiswa' => 22030001,
        'nama_mahasiswa' => 'Adeeva Nadia Zahra',
        'angkatan_mahasiswa' => 2022,
        'kd_prodi' => $prodi->kd_prodi,
    ])->assertRedirect(route('mahasiswa.index'));

    $this->assertDatabaseHas('mahasiswa', [
        'nim_mahasiswa' => 22030001,
        'nama_mahasiswa' => 'Adeeva Nadia Zahra',
        'angkatan_mahasiswa' => 2022,
        'kd_prodi' => 'D3TI',
    ]);

    $this->get(route('mahasiswa.index'))
        ->assertOk()
        ->assertSee('22030001')
        ->assertSee('Adeeva Nadia Zahra')
        ->assertSee('D3 Teknik Informatika');

    $this->get(route('mahasiswa.edit', 22030001))
        ->assertOk()
        ->assertSee('Adeeva Nadia Zahra');

    $this->put(route('mahasiswa.update', 22030001), [
        'nim_mahasiswa' => 22030001,
        'nama_mahasiswa' => 'Adeeva Nadia',
        'angkatan_mahasiswa' => 2023,
        'kd_prodi' => $prodi->kd_prodi,
    ])->assertRedirect(route('mahasiswa.index'));

    $this->assertDatabaseHas('mahasiswa', [
        'nim_mahasiswa' => 22030001,
        'nama_mahasiswa' => 'Adeeva Nadia',
        'angkatan_mahasiswa' => 2023,
    ]);

    $this->delete(route('mahasiswa.destroy', 22030001))
        ->assertRedirect(route('mahasiswa.index'));

    $this->assertDatabaseMissing('mahasiswa', [
        'nim_mahasiswa' => 22030001,
    ]);
});

test('mahasiswa store validates required and existing prodi fields', function () {
    $this->post(route('mahasiswa.store'), [
        'nim_mahasiswa' => '',
        'nama_mahasiswa' => '',
        'angkatan_mahasiswa' => 1990,
        'kd_prodi' => 'INVALID',
    ])->assertSessionHasErrors([
        'nim_mahasiswa',
        'nama_mahasiswa',
        'angkatan_mahasiswa',
        'kd_prodi',
    ]);
});
