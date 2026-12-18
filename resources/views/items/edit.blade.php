@extends('layouts.app')

@section('title', 'Edit Barang - Sistem Inventaris Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Edit Data Barang</h3>
    <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card card-stat">
    <div class="card-body p-4">
        <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="kode_barang" class="form-label">Kode Barang <span class="text-danger">*</span></label>
                    <input type="text" name="kode_barang" id="kode_barang" value="{{ old('kode_barang', $item->kode_barang) }}"
                           class="form-control @error('kode_barang') is-invalid @enderror" required>
                    @error('kode_barang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                    <input type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang', $item->nama_barang) }}"
                           class="form-control @error('nama_barang') is-invalid @enderror" required>
                    @error('nama_barang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            <div class="col-md-4">
                <label for="stok_minimum" class="form-label">Stok Minimum <span class="text-danger">*</span></label>
                <input type="number" name="stok_minimum" id="stok_minimum" value="{{ old('stok_minimum', $item->stok_minimum) }}" min="0"
                    class="form-control @error('stok_minimum') is-invalid @enderror" required>
                    @error('stok_minimum')
                <div class="invalid-feedback">{{ $message }}</div>
                 @enderror
                </div>

                <div class="col-md-4">
                    <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                    <input type="number" name="stok" id="stok" value="{{ old('stok', $item->stok) }}" min="0"
                           class="form-control @error('stok') is-invalid @enderror" required>
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                    <input type="text" name="satuan" id="satuan" value="{{ old('satuan', $item->satuan) }}"
                           class="form-control @error('satuan') is-invalid @enderror" required>
                    @error('satuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="harga" class="form-label">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga" id="harga" value="{{ old('harga', $item->harga) }}" min="0" step="100"
                           class="form-control @error('harga') is-invalid @enderror" required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="kondisi" class="form-label">Kondisi <span class="text-danger">*</span></label>
                    <select name="kondisi" id="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                        @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $k)
                            <option value="{{ $k }}" {{ old('kondisi', $item->kondisi) == $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                    @error('kondisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="lokasi" class="form-label">Lokasi Penyimpanan</label>
                    <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi', $item->lokasi) }}"
                           class="form-control @error('lokasi') is-invalid @enderror">
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="gambar" class="form-label">Ganti Foto Barang (Opsional)</label>
                    <input type="file" name="gambar" id="gambar" accept="image/*"
                           class="form-control @error('gambar') is-invalid @enderror">
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if($item->gambar)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}" class="img-thumbnail" style="max-height: 120px;">
                        </div>
                    @endif
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Perbarui Barang
                </button>
                <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
