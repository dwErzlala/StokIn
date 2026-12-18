@extends('layouts.app')

@section('title', 'Dashboard - StokIn')

@section('content')
@php $firstName = explode(' ', trim(auth()->user()->name))[0]; @endphp

<div class="page-head">
    <div>
        <h1 class="page-title">Hai, {{ $firstName }}! 👋</h1>
        <p class="page-sub">Ini ringkasan inventaris kamu hari ini. Yuk, cek stoknya.</p>
    </div>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('items.create') }}" class="btn btn-stokin">
            <i class="bi bi-plus-lg me-1"></i>Tambah Barang
        </a>
    @endif
</div>

<div class="hero-banner">
    <h6>STOK TERPANTAU, KERJA LEBIH TENANG.</h6>
    <p>Pantau barang masuk, keluar, dan stok yang perlu diperhatikan.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stokin-card stat-card">
            <div class="icon-box c-blue"><i class="bi bi-box-seam"></i></div>
            <div>
                <div class="stat-label">Total Barang</div>
                <div class="stat-value">{{ number_format($totalItems) }}</div>
                <div class="stat-note">Item terdata</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stokin-card stat-card">
            <div class="icon-box c-green"><i class="bi bi-check-lg"></i></div>
            <div>
                <div class="stat-label">Stok Tersedia</div>
                <div class="stat-value">{{ number_format($stokTersedia) }}</div>
                <div class="stat-note">{{ $persenTersedia }}% dari total</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stokin-card stat-card">
            <div class="icon-box c-amber"><i class="bi bi-exclamation-lg"></i></div>
            <div>
                <div class="stat-label">Stok Menipis</div>
                <div class="stat-value">{{ number_format($stokMenipis) }}</div>
                <div class="stat-note">Perlu dicek</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stokin-card stat-card">
            <div class="icon-box c-purple"><i class="bi bi-tags"></i></div>
            <div>
                <div class="stat-label">Kategori</div>
                <div class="stat-value">{{ str_pad($totalCategories, 2, '0', STR_PAD_LEFT) }}</div>
                <div class="stat-note">Jenis kategori</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="stokin-card h-100">
            <div class="card-head">
                <h6>Aktivitas Terbaru</h6>
                <small>Update terakhir di inventaris</small>
            </div>
            @forelse($recentActivities as $item)
                @php
                    $baru = $item->created_at->eq($item->updated_at);
                    $hari = $item->updated_at->isToday() ? 'Hari ini'
                        : ($item->updated_at->isYesterday() ? 'Kemarin' : $item->updated_at->translatedFormat('d M Y'));
                @endphp
                <a href="{{ route('items.show', $item) }}" class="list-row">
                    <span class="dot {{ $baru ? 'dot-green' : 'dot-blue' }}"></span>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $item->nama_barang }}</div>
                        <small class="text-muted">
                            {{ $baru ? 'Barang baru' : 'Pembaruan data' }} · {{ $hari }} · {{ $item->updated_at->format('H:i') }}
                        </small>
                    </div>
                    <span class="pill {{ $baru ? 'c-green' : 'c-blue' }}">{{ $baru ? 'Ditambahkan' : 'Diperbarui' }}</span>
                </a>
            @empty
                <div class="p-4 text-center text-muted small">Belum ada aktivitas.</div>
            @endforelse
        </div>
    </div>

    <div class="col-lg-5">
        <div class="stokin-card h-100">
            <div class="card-head">
                <h6>Perlu Perhatian</h6>
                <small>Stok yang hampir habis</small>
            </div>
            @forelse($lowStockItems as $item)
                <div class="list-row">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $item->nama_barang }}</div>
                        <small class="text-muted">
                            {{ $item->stok > 0 ? $item->stok . ' ' . mb_strtolower($item->satuan) . ' tersedia' : 'Stok habis' }}
                        </small>
                    </div>
                    <span class="pill c-{{ $item->status_color }}">Min. {{ $item->stok_minimum }}</span>
                </div>
            @empty
                <div class="p-4 text-center text-muted small">Semua stok aman 🎉</div>
            @endforelse
            <a href="{{ route('items.index') }}" class="link-all">Lihat semua barang →</a>
        </div>
    </div>
</div>
@endsection