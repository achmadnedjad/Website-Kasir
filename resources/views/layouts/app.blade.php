<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Informasi Kasir')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .sidebar { min-height: 100vh; background: #111827; }
        .sidebar .nav-link { color: #cbd5e1; border-radius: .5rem; }
        .sidebar .nav-link.active, .sidebar .nav-link:hover { background: #2563eb; color: #fff; }
        .metric-card { border: 0; border-radius: .75rem; box-shadow: 0 8px 24px rgba(15, 23, 42, .08); }
        .product-thumb { width: 54px; height: 54px; object-fit: cover; border-radius: .5rem; }
        @media print { .no-print { display: none !important; } body { background: #fff; } }
    </style>
    @stack('styles')
</head>
<body>
@auth
<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-2 sidebar p-3 no-print">
            <h5 class="text-white mb-4">POS Kasir</h5>
            <nav class="nav flex-column gap-1">
                @if(auth()->user()->isAdmin())
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">User</a>
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Produk</a>
                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">Laporan</a>
                @endif
                <a class="nav-link {{ request()->routeIs('cashier.*') ? 'active' : '' }}" href="{{ route('cashier.index') }}">Kasir</a>
                <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">Transaksi</a>
            </nav>
        </aside>
        <main class="col-lg-10 p-0">
            <nav class="navbar navbar-expand bg-white border-bottom px-4 no-print">
                <span class="navbar-brand mb-0">@yield('title', 'Dashboard')</span>
                <div class="ms-auto d-flex align-items-center gap-3">
                    <span class="small text-muted">{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm">Logout</button>
                    </form>
                </div>
            </nav>
            <div class="p-4">
                @include('layouts.flash')
                @yield('content')
            </div>
        </main>
    </div>
</div>
@else
    @yield('content')
@endauth
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    document.querySelectorAll('.datatable').forEach((table) => new DataTable(table, { paging: false, info: false }));
</script>
@stack('scripts')
</body>
</html>
