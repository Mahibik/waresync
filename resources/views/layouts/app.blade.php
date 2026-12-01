@php
    $user = auth()->user();
    $admin = $user->role === 'admin';
    $t = request('type') === 'out' ? 'out' : 'in';
    $isMove = request()->routeIs('movements.*');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')</head>
<body>
<div class="shell">
    <aside class="side">
        <div class="brand"><x-logo :size="34" word-class="lbl"/></div>
        <nav class="nav" aria-label="Navigasi utama">
            <a href="{{ route('dashboard') }}" title="Dashboard" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}"><x-icon name="dashboard"/><span class="lbl">Dashboard</span></a>
            <a href="{{ route('items.index') }}" title="{{ $admin ? 'Data Barang' : 'Stok Barang' }}" class="{{ request()->routeIs('items.*') ? 'on' : '' }}"><x-icon name="layers"/><span class="lbl">{{ $admin ? 'Data Barang' : 'Stok' }}</span></a>
            <a href="{{ route('movements.index', ['type' => 'in']) }}" title="Barang Masuk" class="{{ $isMove && $t === 'in' ? 'on' : '' }}"><x-icon name="in"/><span class="lbl">Barang Masuk</span></a>
            <a href="{{ route('movements.index', ['type' => 'out']) }}" title="Barang Keluar" class="{{ $isMove && $t === 'out' ? 'on' : '' }}"><x-icon name="out"/><span class="lbl">Barang Keluar</span></a>
            <a href="{{ route('reports.index') }}" title="Laporan" class="{{ request()->routeIs('reports.*') ? 'on' : '' }}"><x-icon name="chart"/><span class="lbl">Laporan</span></a>
            @if ($admin)
                <a href="{{ route('master.index') }}" title="Master Data" class="{{ request()->routeIs('master.*') ? 'on' : '' }}"><x-icon name="tag"/><span class="lbl">Master Data</span></a>
                <a href="{{ route('users.index') }}" title="Pengguna" class="{{ request()->routeIs('users.*') ? 'on' : '' }}"><x-icon name="users"/><span class="lbl">Pengguna</span></a>
            @endif
        </nav>
        <form class="logout" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" title="Keluar"><x-icon name="logout"/><span class="lbl">Keluar</span></button>
        </form>
    </aside>

    <main class="main">
        <header class="top">
            <div>@yield('heading')</div>
            <div class="who">
                <span class="chip">{{ now()->format('d/m/Y') }}</span>
                <div class="avatar" aria-hidden="true">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                <div><b>{{ $user->name }}</b><small>{{ $admin ? 'Admin' : 'Staff gudang' }}</small></div>
            </div>
        </header>
        @if (session('ok'))<div class="flash" role="status">{{ session('ok') }}</div>@endif
        @if (session('err'))<div class="flash bad" role="alert">{{ session('err') }}</div>@endif
        @yield('content')
    </main>
</div>

@if ($admin)
<dialog id="del-dialog" aria-labelledby="del-title">
    <form method="POST" id="del-form">
        @csrf @method('DELETE')
        <h3 id="del-title">Hapus <span id="del-name"></span>?</h3>
        <p class="sub">Tindakan ini tidak dapat dibatalkan.</p>
        <div class="actions">
            <button type="button" class="btn sec" data-close>Batal</button>
            <button type="submit" class="btn danger">Hapus</button>
        </div>
    </form>
</dialog>
@endif

<script>
document.addEventListener('click', e => {
    const del = e.target.closest('[data-del]');
    if (del) {
        document.getElementById('del-form').action = del.dataset.action;
        document.getElementById('del-name').textContent = del.dataset.name;
        document.getElementById('del-dialog').showModal();
    }
    const open = e.target.closest('[data-open]');
    if (open) document.getElementById(open.dataset.open).showModal();
    if (e.target.closest('[data-close]')) e.target.closest('dialog').close();
    if (e.target.tagName === 'DIALOG') e.target.close();
});
</script>
</body>
</html>
