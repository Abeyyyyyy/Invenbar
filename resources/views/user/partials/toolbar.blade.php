<div class="row">
    <div class="col">
        <x-tombol-tambah label="Tambah User" href="{{ route('user.create') }}" />
        <x-tombol-cetak label="Cetak Laporan User" href="{{ route('user.laporan') }}" />
    </div>

    <div class="col">
        <x-form-search placeholder="Cari nama/email user..." />
    </div>
</div>
