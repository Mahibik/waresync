@extends('layouts.app')
@section('title', 'Laporan – WARESYNC')
@section('heading')
    <h1>Laporan</h1>
    <p class="sub">Posisi stok dan mutasi barang per periode.</p>
@endsection

@section('content')
@if ($errors->any())<div class="flash bad" role="alert">@foreach ($errors->all() as $m)<div>{{ $m }}</div>@endforeach</div>@endif

<div class="card" style="margin-bottom:14px">
    <form method="GET" action="{{ route('reports.index') }}" class="rfilter">
        <div><label for="from">Dari tanggal</label><input id="from" type="date" name="from" value="{{ $from }}"></div>
        <div><label for="to">Sampai tanggal</label><input id="to" type="date" name="to" value="{{ $to }}"></div>
        <div><label for="item_id">Barang</label>
            <select id="item_id" name="item_id"><option value="">Semua barang</option>@foreach ($items as $i)<option value="{{ $i->id }}" @selected($itemId == $i->id)>{{ $i->name }}</option>@endforeach</select></div>
        <div><label for="type">Jenis mutasi</label>
            <select id="type" name="type"><option value="">Masuk &amp; keluar</option><option value="in" @selected($type === 'in')>Barang masuk</option><option value="out" @selected($type === 'out')>Barang keluar</option></select></div>
        <button class="btn" type="submit">Terapkan</button>
    </form>
</div>

<div class="kpis" style="grid-template-columns:repeat(3,1fr)">
    <div class="kpi card"><div class="l">Total masuk <x-icon name="in"/></div><div class="v" style="color:var(--ok)">+{{ number_format($totalIn, 0, ',', '.') }}</div><small>{{ $from }} s/d {{ $to }}</small></div>
    <div class="kpi card"><div class="l">Total keluar <x-icon name="out"/></div><div class="v" style="color:var(--pri-h)">−{{ number_format($totalOut, 0, ',', '.') }}</div><small>{{ $from }} s/d {{ $to }}</small></div>
    <div class="kpi card"><div class="l">Jumlah transaksi <x-icon name="layers"/></div><div class="v">{{ $trxCount }}</div><small>Pada periode terpilih</small></div>
</div>

<div class="card" style="margin-bottom:14px">
    <div class="card-h">
        <div><h3>Laporan Stok</h3><p class="sub">Stok saat ini dan pergerakan selama periode</p></div>
        <a class="btn sec" href="{{ request()->fullUrlWithQuery(['export' => 'stok', 'page' => null]) }}"><x-icon name="download"/>Ekspor CSV</a>
    </div>
    <div class="wrap">
        <table>
            <tr><th>SKU</th><th>Nama Barang</th><th>Kategori</th><th class="num">Masuk</th><th class="num">Keluar</th><th class="num">Stok Saat Ini</th><th class="num">Stok Min.</th><th>Status</th></tr>
            @forelse ($stock as $i)
                <tr>
                    <td><small style="color:var(--t2)">{{ $i->sku }}</small></td>
                    <td class="name">{{ $i->name }}</td>
                    <td>{{ $i->category->name }}</td>
                    <td class="num" style="color:var(--ok)">+{{ (int) $i->in_qty }}</td>
                    <td class="num" style="color:var(--pri-h)">−{{ (int) $i->out_qty }}</td>
                    <td class="num"><b>{{ $i->current_stock }}</b> {{ $i->unit->name }}</td>
                    <td class="num">{{ $i->min_stock }}</td>
                    <td><x-status :of="$i->status()"/></td>
                </tr>
            @empty
                <tr><td colspan="8"><div class="empty"><x-icon name="box"/><p>Tidak ada barang.</p></div></td></tr>
            @endforelse
        </table>
    </div>
</div>

<div class="card">
    <div class="card-h">
        <div><h3>Mutasi Barang</h3><p class="sub">Riwayat barang masuk dan keluar pada periode</p></div>
        <a class="btn sec" href="{{ request()->fullUrlWithQuery(['export' => 'mutasi', 'page' => null]) }}"><x-icon name="download"/>Ekspor CSV</a>
    </div>
    <div class="wrap">
        <table>
            <tr><th>No. Transaksi</th><th>Tanggal</th><th>Jenis</th><th>Barang</th><th class="num">Jumlah</th><th>Referensi / tujuan</th><th>Petugas</th></tr>
            @forelse ($movements as $m)
                <tr>
                    <td><small style="color:var(--t2)">{{ $m->number() }}</small></td>
                    <td>{{ $m->moved_at->format('d/m/Y') }}</td>
                    <td><span class="b {{ $m->type === 'in' ? 'b-ok' : 'b-info' }}">{{ $m->type === 'in' ? 'Masuk' : 'Keluar' }}</span></td>
                    <td class="name">{{ $m->item->name }}</td>
                    <td class="num"><b>{{ $m->quantity }}</b> {{ $m->item->unit->name }}</td>
                    <td>{{ $m->note }}</td>
                    <td>{{ $m->user->name }}</td>
                </tr>
            @empty
                <tr><td colspan="7"><div class="empty"><x-icon name="chart"/><p>Tidak ada mutasi pada periode ini.</p></div></td></tr>
            @endforelse
        </table>
    </div>
    {{ $movements->links('pagination.gudang') }}
</div>
@endsection
