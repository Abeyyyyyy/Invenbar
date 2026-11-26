<?php

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\User;
use Spatie\Permission\Models\Permission;

test('location with associated items cannot be deleted', function () {
    Permission::create(['name' => 'manage lokasi']);
    $user = User::factory()->create();
    $user->givePermissionTo('manage lokasi');

    $kategori = Kategori::create(['nama_kategori' => 'Elektronik']);
    $lokasi = Lokasi::create(['nama_lokasi' => 'Ruang Uji']);

    Barang::create([
        'kode_barang' => 'TEST-001',
        'nama_barang' => 'Barang Uji',
        'kategori_id' => $kategori->id,
        'lokasi_id' => $lokasi->id,
        'jumlah' => 1,
        'satuan' => 'Unit',
        'kondisi' => 'Baik',
        'tanggal_pengadaan' => '2026-01-01',
    ]);

    $this->actingAs($user)
        ->delete(route('lokasi.destroy', $lokasi))
        ->assertRedirect(route('lokasi.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('lokasis', ['id' => $lokasi->id]);
});

test('location without associated items can be deleted', function () {
    Permission::create(['name' => 'manage lokasi']);
    $user = User::factory()->create();
    $user->givePermissionTo('manage lokasi');

    $lokasi = Lokasi::create(['nama_lokasi' => 'Ruang Kosong']);

    $this->actingAs($user)
        ->delete(route('lokasi.destroy', $lokasi))
        ->assertRedirect(route('lokasi.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('lokasis', ['id' => $lokasi->id]);
});
