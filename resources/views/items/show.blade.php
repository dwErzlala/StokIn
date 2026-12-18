@extends('layouts.app')

@section('title', 'Detail Barang - Sistem Inventaris Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Detail Barang</h3>
    <div class="d-flex gap-2">
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('items.edit', $item) }}" class="btn btn-warning text-dark">
                <i class="bi bi-pencil-square me-1"></i>Edit
            </a>
        @endif
        <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="card card-stat">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-4 text-center">
                @if($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}" class="img-fluid rounded shadow-sm">
                @else
                    <div class="bg-light border rounded d-flex flex-column align-items-center justify-content-center p-5 text-muted">
                        <i class="bi bi-image fs-1"></i>
                        <span class="small mt-2">Tidak ada foto barang</span>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 180px;">Kode Barang</th>
                        <td><code>{{ $item->kode_barang }}</code></td>
                    </tr>
                    <tr>
                        <th>Nama Barang</th>
                        <td class="fw-bold fs-5">{{ $item->nama_barang }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td><span class="badge bg-secondary">{{ $item->category->name ?? '-' }}</span></td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td>{{ $item->stok }} {{ $item->satuan }}</td>
                    </tr>
                    <tr>
                        <th>Harga Satuan</th>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Total Nilai</th>
                        <td class="fw-semibold text-primary">Rp {{ number_format($item->stok * $item->harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Kondisi</th>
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
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>{{ $item->lokasi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $item->deskripsi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Dicatat Oleh</th>
                        <td>{{ $item->user->name ?? '-' }} ({{ $item->created_at->format('d M Y H:i') }})</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
