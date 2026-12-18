{{-- ============================================================
     BAGIAN A: MENU SIDEBAR
     Ganti seluruh <ul class="nav flex-column mb-3"> ... </ul>
     di dalam <aside> dengan kode ini
     ============================================================ --}}
<ul class="nav flex-column mb-3">
    <li class="nav-item">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
            <i class="bi bi-box2-fill"></i><span>Data Barang</span>
        </a>
    </li>
    <li class="nav-item">
        <span class="nav-link nav-soon"><i class="bi bi-box-arrow-in-down"></i><span>Barang Masuk</span><em class="soon-tag">Segera</em></span>
    </li>
    <li class="nav-item">
        <span class="nav-link nav-soon"><i class="bi bi-box-arrow-up"></i><span>Barang Keluar</span><em class="soon-tag">Segera</em></span>
    </li>
    <li class="nav-item">
        <span class="nav-link nav-soon"><i class="bi bi-file-earmark-bar-graph"></i><span>Laporan</span><em class="soon-tag">Segera</em></span>
    </li>
    @if($user->role === 'admin')
        <li class="nav-item">
            <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill"></i><span>Kategori Barang</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i><span>Manajemen User</span>
            </a>
        </li>
    @endif
</ul>

{{-- ============================================================
     BAGIAN B: CSS
     Tempel tepat SEBELUM </style>
     (setelah blok @media (max-width: 991.98px) { ... })
     ============================================================ --}}
<style>
/* ===== StokIn redesign ===== */
.nav-soon{opacity:.5;cursor:not-allowed}
.soon-tag{margin-left:auto;font-style:normal;font-size:.6rem;font-weight:600;letter-spacing:.04em;background:rgba(255,255,255,.12);padding:.1rem .45rem;border-radius:999px}

.page-head{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1.25rem}
.page-title{font-size:1.65rem;font-weight:700;letter-spacing:-.02em;margin:0}
.page-sub{color:#64748b;font-size:.92rem;margin:.2rem 0 0}
.crumb{font-size:.8rem;color:#64748b;margin-bottom:.35rem}
.crumb a{color:#64748b;text-decoration:none}
.crumb b{color:var(--stokin-blue);font-weight:600}

.hero-banner{position:relative;overflow:hidden;color:#fff;border-radius:16px;padding:1.15rem 1.5rem;margin-bottom:1.5rem;background:linear-gradient(100deg,#0b2545 0%,#0a4fc4 65%,#0066ff 100%)}
.hero-banner::after{content:"";position:absolute;right:-50px;top:-70px;width:230px;height:230px;border-radius:50%;background:rgba(255,255,255,.08)}
.hero-banner h6{font-size:.78rem;font-weight:700;letter-spacing:.09em;margin:0 0 .3rem}
.hero-banner p{margin:0;font-size:.88rem;color:#cfe0ff;position:relative}

.stat-card{display:flex;align-items:center;gap:1rem;padding:1.1rem 1.25rem;height:100%}
.stat-card .icon-box{width:48px;height:48px;font-size:1.25rem;border-radius:12px}
.stat-label{font-size:.78rem;font-weight:600;color:#64748b}
.stat-value{font-size:1.75rem;font-weight:700;line-height:1.15}
.stat-note{font-size:.75rem;color:#94a3b8}

.c-blue{background:#dbeafe;color:#1d4ed8}
.c-green{background:#dcfce7;color:#15803d}
.c-amber{background:#fef3c7;color:#b45309}
.c-red{background:#fee2e2;color:#b91c1c}
.c-purple{background:#ede9fe;color:#6d28d9}

.card-head{padding:1rem 1.25rem;border-bottom:1px solid #f1f5f9}
.card-head h6{margin:0;font-weight:700}
.card-head small{color:#94a3b8}
.list-row{display:flex;align-items:center;gap:.85rem;padding:.8rem 1.25rem;border-bottom:1px solid #f1f5f9;text-decoration:none;color:inherit}
a.list-row:hover{background:#f8fafc;color:inherit}
.dot{width:9px;height:9px;border-radius:50%;flex-shrink:0}
.dot-green{background:#22c55e}
.dot-blue{background:#3b82f6}
.pill,.badge-status{display:inline-flex;align-items:center;gap:.4rem;font-size:.74rem;font-weight:600;padding:.28rem .7rem;border-radius:999px;white-space:nowrap}
.badge-status::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
.link-all{display:block;padding:.9rem 1.25rem;font-size:.85rem;font-weight:600;color:var(--stokin-blue);text-decoration:none}

.filter-bar{display:flex;flex-wrap:wrap;gap:.6rem;align-items:center}
.search-box{position:relative;flex:1 1 260px}
.search-box i{position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:#94a3b8}
.search-box input{padding-left:2.4rem}
.filter-bar .form-select{width:auto;min-width:160px}
.form-control,.form-select{border-radius:10px;border-color:var(--stokin-border);font-size:.9rem}
.form-control:focus,.form-select:focus{border-color:var(--stokin-blue);box-shadow:0 0 0 .2rem rgba(0,102,255,.12)}
.form-label{font-size:.85rem;font-weight:600}

.table-stokin{margin:0}
.table-stokin thead th{font-size:.7rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:#64748b;background:#f8fafc;border-bottom:1px solid var(--stokin-border);padding:.8rem 1rem;white-space:nowrap}
.table-stokin tbody td{padding:.85rem 1rem;vertical-align:middle;border-color:#f1f5f9;font-size:.9rem}
.table-stokin tbody tr:hover{background:#f8fafc}
.kode-pill{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:.78rem;font-weight:600;background:#eff6ff;color:#1d4ed8;padding:.2rem .5rem;border-radius:6px}
.btn-dots{width:32px;height:32px;border:0;background:transparent;border-radius:8px;color:#64748b}
.btn-dots:hover,.btn-dots.show{background:#f1f5f9;color:#0f172a}
.table-foot{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:.75rem;padding:.9rem 1.25rem;border-top:1px solid #f1f5f9;font-size:.85rem;color:#64748b}
.table-foot .pagination{margin:0}
.table-foot nav p.small{display:none}
.page-link{border:0;border-radius:8px!important;margin:0 2px;color:#475569}
.page-item.active .page-link{background:var(--stokin-blue);color:#fff}

.form-section{font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;margin:1.75rem 0 .85rem;padding-top:1.25rem;border-top:1px dashed var(--stokin-border)}
.tip-card{padding:1.25rem 1.4rem}
.tip-card ul{padding-left:1.1rem;margin:.75rem 0 0;color:#475569;font-size:.88rem}
.tip-card li{margin-bottom:.4rem}
.quick-tip{margin-top:1rem;border-radius:14px;padding:1.1rem 1.3rem;color:#fff;background:linear-gradient(120deg,#0a4fc4,#0066ff)}
.quick-tip small{display:block;font-size:.68rem;font-weight:700;letter-spacing:.1em;opacity:.8;margin-bottom:.3rem}
</style>