@extends('layouts.app')

@section('title', 'Data Barang - StokIn')

@section('content')
@php $isAdmin = auth()->user()->role === 'admin'; @endphp

<div class="page-head">
    <div>
        <h1 class="page-title">Data Barang</h1>
        <p class="page-sub">Semua inventaris dalam satu tampilan. Cari dan kelola dengan cepat.</p>
    </div>
    @if($isAdmin)
        <a href="{{ route('items.create') }}" class="btn btn-stokin">
            <i class="bi bi-plus-lg me-1"></i>Tambah Barang
        </a>
    @endif
</div>

<div class="hero-banner">
    <h6>INVENTARIS</h6>
    <p>Pantau nama, kategori, jumlah, dan lokasi barang.</p>
</div>

<div class="stokin-card">
    <form action="{{ route('items.index') }}" method="GET" class="filter-bar p-3">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                   placeholder="Cari nama atau kode barang...">
        </div>
        <select name="category_id" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            @foreach(['tersedia' => 'Tersedia', 'menipis' => 'Menipis', 'habis' => 'Habis'] as $val => $label)
                <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <a href="{{ route('items.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
        </a>
    </form>

    <div class="table-responsive">
        <table class="table table-stokin align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td><span class="kode-pill">{{ $item->kode_barang }}</span></td>
                        <td class="fw-semibold">{{ $item->nama_barang }}</td>
                        <td>{{ $item->category->name ?? '-' }}</td>
                        <td>{{ $item->stok }} {{ mb_strtolower($item->satuan) }}</td>
                        <td>{{ $item->lokasi ?? '-' }}</td>
                        <td><span class="badge-status c-{{ $item->status_color }}">{{ $item->status_stok }}</span></td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button type="button" class="btn-dots" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('items.show', $item) }}">
                                            <i class="bi bi-eye me-2"></i>Detail
                                        </a>
                                    </li>
                                    @if($isAdmin)
                                        <li>
                                            <a class="dropdown-item" href="{{ route('items.edit', $item) }}">
                                                <i class="bi bi-pencil-square me-2"></i>Edit
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('items.destroy', $item) }}" method="POST" class="form-delete">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bi bi-trash me-2"></i>Hapus
                                                </button>
                                            </form>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada data barang yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-foot">
        <span>
            @if($items->count())
                Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }} barang
            @else
                Tidak ada barang
            @endif
        </span>
        @if($items->hasPages())
            {{ $items->links('pagination::bootstrap-5') }}
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Supaya menu "•••" tidak terpotong oleh table-responsive
    document.querySelectorAll('.btn-dots').forEach(function (el) {
        new bootstrap.Dropdown(el, {
            popperConfig: function (cfg) { return Object.assign({}, cfg, { strategy: 'fixed' }); }
        });
    });
</script>
@endpush