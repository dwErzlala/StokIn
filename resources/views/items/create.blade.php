@extends('layouts.app')

@section('title', 'Tambah Barang - StokIn')

@section('content')
@php $satuanList = ['Unit', 'Pcs', 'Box', 'Rim', 'Set', 'Pack', 'Buah']; @endphp

<div class="page-head">
    <div>
        <div class="crumb"><a href="{{ route('items.index') }}">Data Barang</a> / <b>Tambah Barang</b></div>
        <h1 class="page-title">Tambah Barang</h1>
        <p class="page-sub">Tambah data baru supaya stok tetap rapi dan mudah dilacak.</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="stokin-card p-4">
            <h6 class="fw-bold mb-0">Informasi Barang</h6>
            <p class="text-muted small mb-3">Lengkapi detail barang di bawah ini.</p>

            <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama_barang" class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang') }}"
                               class="form-control @error('nama_barang') is-invalid @enderror"
                               placeholder="Contoh: Laptop Lenovo ThinkPad" required>
                        @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="kode_barang" class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang" id="kode_barang" value="{{ old('kode_barang') }}"
                               class="form-control @error('kode_barang') is-invalid @enderror"
                               placeholder="Contoh: BRG-009" required>
                        @error('kode_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select name="category_id" id="category_id"
                                class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Pilih kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="stok" class="form-label">Jumlah / Stok</label>
                        <input type="number" name="stok" id="stok" value="{{ old('stok') }}" min="0"
                               class="form-control @error('stok') is-invalid @enderror"
                               placeholder="Masukkan jumlah barang" required>
                        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="satuan" class="form-label">Satuan</label>
                        <select name="satuan" id="satuan" class="form-select @error('satuan') is-invalid @enderror" required>
                            <option value="">Pilih satuan</option>
                            @foreach($satuanList as $s)
                                <option value="{{ $s }}" {{ old('satuan') === $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="lokasi" class="form-label">Lokasi Penyimpanan</label>
                        <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi') }}"
                               class="form-control @error('lokasi') is-invalid @enderror"
                               placeholder="Contoh: Lab Komputer">
                        @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="deskripsi" class="form-label">Deskripsi <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea name="deskripsi" id="deskripsi" rows="3"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Tambahkan keterangan barang...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-section">Detail Tambahan</div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="stok_minimum" class="form-label">Stok Minimum</label>
                        <input type="number" name="stok_minimum" id="stok_minimum" value="{{ old('stok_minimum', 5) }}" min="0"
                               class="form-control @error('stok_minimum') is-invalid @enderror" required>
                        @error('stok_minimum') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="harga" class="form-label">Harga Satuan (Rp)</label>
                        <input type="number" name="harga" id="harga" value="{{ old('harga', 0) }}" min="0" step="100"
                               class="form-control @error('harga') is-invalid @enderror" required>
                        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="kondisi" class="form-label">Kondisi</label>
                        <select name="kondisi" id="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                            @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $k)
                                <option value="{{ $k }}" {{ old('kondisi', 'Baik') == $k ? 'selected' : '' }}>{{ $k }}</option>
                            @endforeach
                        </select>
                        @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="gambar" class="form-label">Foto Barang <span class="text-muted fw-normal">(Opsional, maks 2MB)</span></label>
                        <input type="file" name="gambar" id="gambar" accept="image/*"
                               class="form-control @error('gambar') is-invalid @enderror">
                        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('items.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-stokin">
                        <i class="bi bi-save me-1"></i>Simpan Barang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="stokin-card tip-card">
            <h6 class="fw-bold mb-0">Biar Data Tetap Rapi</h6>
            <ul>
                <li>Nama barang dibuat jelas.</li>
                <li>Kode barang harus unik.</li>
                <li>Isi stok sesuai jumlah aktual.</li>
                <li>Tentukan lokasi penyimpanan.</li>
            </ul>
        </div>
        <div class="quick-tip">
            <small>QUICK TIP</small>
            Data yang lengkap bikin barang lebih gampang dicari.
        </div>
    </div>
</div>
@endsection