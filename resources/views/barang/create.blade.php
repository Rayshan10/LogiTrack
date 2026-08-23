@extends('layouts.app')

@section('content')

<div class="card card-dashboard">

    <div class="card-body">

        <h3 class="mb-4">Tambah Barang</h3>

        <form action="{{ route('barang.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Kode Barang</label>
                <input type="text"
                       class="form-control"
                       value="Otomatis oleh sistem"
                       readonly>
                <small class="text-muted">
                    Kode barang akan dibuat otomatis saat data disimpan.
                </small>
            </div>

            <div class="mb-3">
                <label>Nama Barang</label>
                <input type="text"
                       name="nama_barang"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoriOptions as $kategori)
                        <option value="{{ $kategori }}">
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Jumlah</label>
                <input type="number"
                       name="jumlah"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>Tingkat Urgensi</label>
                <select name="urgensi" class="form-control">
                    <option value="1">Rendah</option>
                    <option value="3">Sedang</option>
                    <option value="5">Tinggi</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Lama Penyimpanan</label>
                <input type="number"
                       name="lama_penyimpanan"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Tingkat Keterlambatan</label>
                <input type="number"
                       name="tingkat_keterlambatan"
                       class="form-control">
            </div>

            <button type="submit"
                    class="btn btn-primary">
                Simpan
            </button>

        </form>

    </div>

</div>

@endsection