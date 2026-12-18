@extends('layouts.app')

@section('title', 'Data Barang - Sistem Inventaris Barang')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1">Data Inventaris Barang</h3>
        <p class="text-muted mb-0">Daftar seluruh barang inventaris yang tercatat di sistem.</p>
    </div>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('items.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Tambah Barang
        </a>
    @endif
</div>

<div class="card card-stat mb-4">
    <div class="card-body">
        <form action="{{ route('items.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="search" class="form-label small text-muted mb-1">Cari Barang</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                       class="form-control" placeholder="Kode, nama barang, atau lokasi...">
            </div>
            <div class="col-md-3">
                <label for="category_id" class="form-label small text-muted mb-1">Kategori</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="kondisi" class="form-label small text-muted mb-1">Kondisi</label>
                <select name="kondisi" id="kondisi" class="form-select">
                    <option value="">-- Semua Kondisi --</option>
                    @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $k)
                        <option value="{{ $k }}" {{ request('kondisi') == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="{{ route('items.index') }}" class="btn btn-outline-secondary" title="Reset">
                    <i class="bi bi-arrow-clockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card card-stat">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Harga Satuan</th>
                    <th>Kondisi</th>
                    <th>Lokasi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $item)
                    <tr>
                        <td>{{ $items->firstItem() + $index }}</td>
                        <td><code>{{ $item->kode_barang }}</code></td>
                        <td class="fw-medium">{{ $item->nama_barang }}</td>
                        <td>{{ $item->category->name ?? '-' }}</td>
                        <td>{{ $item->stok }} {{ $item->satuan }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $badge = match($item->kondisi) {
                                    'Baik' => 'bg-success',
                                    'Rusak Ringan' => 'bg-warning text-dark',
                                    'Rusak Berat' => 'bg-danger',
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ $item->kondisi }}</span>
                        </td>
                        <td>{{ $item->lokasi ?? '-' }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-warning text-dark" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('items.destroy', $item) }}" method="POST" class="d-inline form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Tidak ada data barang yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($items->hasPages())
        <div class="card-footer bg-white">
            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
