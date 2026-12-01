@extends('layouts.app')
@section('title', 'Data Barang – WARESYNC')
@php
    $admin = auth()->user()->role === 'admin';
    $f = request()->only(['q', 'kategori', 'status']);
    $catName = $categories->firstWhere('id', (int) request('kategori'))?->name;
    $filtered = collect($f)->filter()->isNotEmpty();
@endphp
@section('heading')
    <h1>{{ $admin ? 'Data Barang' : 'Stok Barang' }}</h1>
    <p class="sub">{{ $admin ? 'Kelola seluruh barang dalam inventory.' : 'Lihat ketersediaan stok terkini.' }}</p>
@endsection

@section('content')
@include('partials.errors')
@if ($admin)
    <div style="display:flex;justify-content:flex-end;margin:-8px 0 14px">
        <button type="button" class="btn" data-open="item-dialog"><x-icon name="plus"/>Tambah Barang</button>
    </div>
@endif

<div class="kpis">
    @foreach ([['', 'Semua Barang', $counts['all']], ['aman', 'Stok Aman', $counts['aman']], ['menipis', 'Stok Menipis', $counts['menipis']], ['habis', 'Stok Habis', $counts['habis']]] as [$key, $label, $n])
        <a class="kpi card {{ (request('status') ?? '') === $key ? 'on' : '' }}" href="{{ route('items.index', array_filter(['status' => $key, 'q' => request('q'), 'kategori' => request('kategori')])) }}" style="padding:14px 18px">
            <div class="l">{{ $label }}</div>
            <div class="v" style="font-size:26px;margin:6px 0 0">{{ $n }}</div>
        </a>
    @endforeach
</div>

<div class="card">
    <form method="GET" action="{{ route('items.index') }}" class="toolbar">
        <div class="search"><x-icon name="search"/><input name="q" value="{{ request('q') }}" placeholder="Cari nama barang atau SKU" aria-label="Cari barang"></div>
        <select name="kategori" aria-label="Filter kategori">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('kategori') == $c->id)>{{ $c->name }}</option>@endforeach
        </select>
        <select name="status" aria-label="Filter status stok">
            <option value="">Semua status</option>
            @foreach (['aman' => 'Aman', 'menipis' => 'Menipis', 'habis' => 'Habis'] as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach
        </select>
        <select name="per" aria-label="Baris per halaman">
            @foreach ([10, 25, 50] as $n)<option value="{{ $n }}" @selected($per === $n)>{{ $n }} / hal</option>@endforeach
        </select>
        <div style="display:flex;gap:8px">
            <button class="btn" type="submit">Terapkan</button>
            @if ($filtered)<a class="btn sec" href="{{ route('items.index') }}">Reset</a>@endif
        </div>
    </form>

    @if ($filtered)
        <div class="chips">
            <small style="align-self:center">{{ $items->total() }} hasil</small>
            @if (request('q'))<span class="chip">Cari: {{ request('q') }} <a href="{{ request()->fullUrlWithQuery(['q' => null, 'page' => null]) }}" aria-label="Hapus filter pencarian"><x-icon name="x"/></a></span>@endif
            @if ($catName)<span class="chip">{{ $catName }} <a href="{{ request()->fullUrlWithQuery(['kategori' => null, 'page' => null]) }}" aria-label="Hapus filter kategori"><x-icon name="x"/></a></span>@endif
            @if (request('status'))<span class="chip">Status: {{ ucfirst(request('status')) }} <a href="{{ request()->fullUrlWithQuery(['status' => null, 'page' => null]) }}" aria-label="Hapus filter status"><x-icon name="x"/></a></span>@endif
        </div>
    @endif

    <div class="wrap" style="margin-top:14px">
        <table>
            <tr><th>SKU</th><th>Nama Barang</th><th>Kategori</th><th>Satuan</th><th class="num">Stok</th><th class="num">Stok Min.</th><th>Status</th>@if ($admin)<th class="num">Aksi</th>@endif</tr>
            @forelse ($items as $i)
                <tr>
                    <td><small style="color:var(--t2)">{{ $i->sku }}</small></td>
                    <td class="name">{{ $i->name }}</td>
                    <td>{{ $i->category->name }}</td>
                    <td>{{ $i->unit->name }}</td>
                    <td class="num"><b>{{ $i->current_stock }}</b></td>
                    <td class="num">{{ $i->min_stock }}</td>
                    <td><x-status :of="$i->status()"/></td>
                    @if ($admin)
                        <td class="num"><div class="acts">
                            <button type="button" class="btn ico edit" title="Edit {{ $i->name }}" aria-label="Edit {{ $i->name }}" data-edit-item data-action="{{ route('items.update', $i) }}" data-name="{{ $i->name }}" data-sku="{{ $i->sku }}" data-cat="{{ $i->category_id }}" data-unit="{{ $i->unit_id }}" data-min="{{ $i->min_stock }}"><x-icon name="pencil"/></button>
                            <button type="button" class="btn ico" title="Hapus {{ $i->name }}" aria-label="Hapus {{ $i->name }}" data-del data-name="{{ $i->name }}" data-action="{{ route('items.destroy', $i) }}"><x-icon name="trash"/></button>
                        </div></td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="8"><div class="empty"><x-icon name="box"/><p>{{ $filtered ? 'Tidak ada barang yang cocok dengan filter.' : 'Belum ada barang.' }}</p></div></td></tr>
            @endforelse
        </table>
    </div>
    {{ $items->links('pagination.gudang') }}
</div>

@if ($admin)
<dialog id="item-dialog" aria-labelledby="item-title">
    <form method="POST" action="{{ route('items.store') }}">
        @csrf
        <h3 id="item-title">Tambah Barang</h3>
        <label for="n">Nama barang</label><input id="n" name="name" value="{{ old('name') }}" required>
        <div class="field-row">
            <div><label for="s">SKU</label><input id="s" name="sku" value="{{ old('sku') }}" required></div>
            <div><label for="c">Kategori</label><select id="c" name="category_id">@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
        </div>
        <div class="field-row">
            <div><label for="u">Satuan</label><select id="u" name="unit_id">@foreach ($units as $u)<option value="{{ $u->id }}" @selected(old('unit_id') == $u->id)>{{ $u->name }}</option>@endforeach</select></div>
            <div><label for="is">Stok awal</label><input id="is" name="initial_stock" type="number" min="0" value="{{ old('initial_stock', 0) }}"></div>
        </div>
        <label for="ms">Stok minimum</label><input id="ms" name="min_stock" type="number" min="0" value="{{ old('min_stock', 10) }}">
        @if (! old('_edit'))@foreach ($errors->all() as $msg)<p class="err" role="alert">{{ $msg }}</p>@endforeach
@endif
        <div class="actions">
            <button type="button" class="btn sec" data-close>Batal</button>
            <button type="submit" class="btn">Simpan barang</button>
        </div>
    </form>
</dialog>
<dialog id="edit-dialog" aria-labelledby="edit-title">
    <form method="POST" id="edit-form">
        @csrf @method('PUT')
        <input type="hidden" name="_edit" value="1">
        <h3 id="edit-title">Edit Barang</h3>
        <label for="e-name">Nama barang</label><input id="e-name" name="name" required>
        <div class="field-row">
            <div><label for="e-sku">SKU</label><input id="e-sku" name="sku" required></div>
            <div><label for="e-cat">Kategori</label><select id="e-cat" name="category_id">@foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
        </div>
        <div class="field-row">
            <div><label for="e-unit">Satuan</label><select id="e-unit" name="unit_id">@foreach ($units as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select></div>
            <div><label for="e-min">Stok minimum</label><input id="e-min" name="min_stock" type="number" min="0"></div>
        </div>
        <p class="hint">Jumlah stok hanya berubah lewat transaksi barang masuk atau keluar.</p>
        <div class="actions">
            <button type="button" class="btn sec" data-close>Batal</button>
            <button type="submit" class="btn">Simpan perubahan</button>
        </div>
    </form>
</dialog>
<script>
document.addEventListener('click', e => {
    const b = e.target.closest('[data-edit-item]');
    if (!b) return;
    const d = b.dataset;
    document.getElementById('edit-form').action = d.action;
    document.getElementById('e-name').value = d.name;
    document.getElementById('e-sku').value = d.sku;
    document.getElementById('e-cat').value = d.cat;
    document.getElementById('e-unit').value = d.unit;
    document.getElementById('e-min').value = d.min;
    document.getElementById('edit-dialog').showModal();
});
</script>
@if ($errors->any() && ! old('_edit'))<script>document.getElementById('item-dialog').showModal()</script>@endif
@endif
@endsection
