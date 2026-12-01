@extends('layouts.app')
@section('title', 'Dashboard Inventory – WARESYNC')
@section('heading')
    <h1>Dashboard Inventory</h1>
    <p class="sub">Ringkasan kondisi persediaan hari ini.</p>
@endsection

@section('content')
<div class="kpis">
    <a class="kpi card" href="{{ route('items.index') }}">
        <div class="l">Total Barang <x-icon name="box"/></div>
        <div class="v">{{ number_format($counts['all'], 0, ',', '.') }}</div>
        <small>SKU terdaftar</small>
    </a>
    <div class="kpi card">
        <div class="l">Total Stok <x-icon name="layers"/></div>
        <div class="v">{{ number_format($totalStock, 0, ',', '.') }}</div>
        <small>Masuk 7 hari: +{{ $in7 }} · Keluar: −{{ $out7 }}</small>
    </div>
    <a class="kpi card" href="{{ route('items.index', ['status' => 'menipis']) }}">
        <div class="l">Stok Menipis <x-icon name="alert"/></div>
        <div class="v" style="color:var(--warn)">{{ $counts['menipis'] }}</div>
        <small>Di bawah batas minimum</small>
    </a>
    <a class="kpi card" href="{{ route('items.index', ['status' => 'habis']) }}">
        <div class="l">Stok Habis <x-icon name="x"/></div>
        <div class="v" style="color:var(--bad)">{{ $counts['habis'] }}</div>
        <small>Kuantitas nol</small>
    </a>
</div>

<div class="g2">
    <div class="card">
        <div class="card-h">
            <div><h3>Pergerakan Stok</h3><p class="sub">Barang masuk dan keluar, 7 hari terakhir</p></div>
            <div class="legend"><span><i style="background:var(--ok)"></i>Masuk</span><span><i style="background:var(--pri)"></i>Keluar</span></div>
        </div>
        <svg viewBox="0 0 560 205" width="100%" role="img" aria-label="Grafik batang barang masuk dan keluar 7 hari terakhir">
            @foreach ([0, .5, 1] as $g)
                <line class="gl" x1="42" x2="552" y1="{{ 170 - $g * 150 }}" y2="{{ 170 - $g * 150 }}"/>
                <text class="axis" x="36" y="{{ 174 - $g * 150 }}" text-anchor="end">{{ round($cmax * $g) }}</text>
            @endforeach
            @foreach ($chart as $k => $c)
                @php
                    $x = 52 + $k * 72;
                    $hi = $c['in'] / $cmax * 150;
                    $ho = $c['out'] / $cmax * 150;
                @endphp
                <rect class="c-in" x="{{ $x }}" y="{{ 170 - $hi }}" width="26" height="{{ $hi }}" rx="4"><title>{{ $c['label'] }} · Masuk {{ $c['in'] }}</title></rect>
                <rect class="c-out" x="{{ $x + 30 }}" y="{{ 170 - $ho }}" width="26" height="{{ $ho }}" rx="4"><title>{{ $c['label'] }} · Keluar {{ $c['out'] }}</title></rect>
                <text class="axis" x="{{ $x + 28 }}" y="192" text-anchor="middle">{{ $c['label'] }}</text>
            @endforeach
        </svg>
    </div>

    <div class="card">
        <div class="card-h"><div><h3>Komposisi Kategori</h3><p class="sub">Proporsi jumlah stok</p></div></div>
        @if ($comp->isEmpty())
            <div class="empty">Belum ada stok untuk ditampilkan.</div>
        @else
            @php $cum = 0; @endphp
            <div class="donut-wrap">
                <svg class="donut" viewBox="0 0 42 42" role="img" aria-label="Grafik donat komposisi stok per kategori">
                    <circle cx="21" cy="21" r="15.9155" fill="none" stroke="#29292F" stroke-width="6"/>
                    @foreach ($comp as $k => $c)
                        <circle cx="21" cy="21" r="15.9155" fill="none" stroke="{{ $palette[$k % count($palette)] }}" stroke-width="6"
                                stroke-dasharray="{{ $c['pct'] }} {{ 100 - $c['pct'] }}" stroke-dashoffset="{{ 25 - $cum }}">
                            <title>{{ $c['name'] }} · {{ $c['qty'] }} unit ({{ $c['pct'] }}%)</title>
                        </circle>
                        @php $cum += $c['pct']; @endphp
                    @endforeach
                    <text class="dtxt" x="21" y="22.5" text-anchor="middle">{{ $totalStock }}</text>
                    <text class="dsub" x="21" y="27" text-anchor="middle">unit</text>
                </svg>
                <div class="dl">
                    @foreach ($comp as $k => $c)
                        <div><span><i style="background:{{ $palette[$k % count($palette)] }}"></i>{{ $c['name'] }}</span><b>{{ $c['pct'] }}%</b></div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<div class="g3">
    <div class="card">
        <div class="card-h"><h3>Aktivitas Terbaru</h3><a href="{{ route('movements.index') }}">Lihat semua</a></div>
        @forelse ($recent as $m)
            <div class="act {{ $m->type }}">
                <x-icon :name="$m->type === 'in' ? 'in' : 'out'"/>
                <div>
                    <b>{{ $m->type === 'in' ? 'Masuk' : 'Keluar' }} · {{ $m->quantity }} {{ $m->item->unit->name }} {{ $m->item->name }}</b>
                    <div><small>{{ $m->user->name }} · {{ $m->moved_at->format('d/m/Y') }} · {{ $m->note }}</small></div>
                </div>
            </div>
        @empty
            <div class="empty">Belum ada transaksi.</div>
        @endforelse
    </div>

    <div class="card">
        <div class="card-h"><h3>Perlu Perhatian</h3></div>
        @forelse ($attention as $i)
            <div class="line">
                <div><b>{{ $i->name }}</b><div><small>{{ $i->current_stock }} {{ $i->unit->name }} · min {{ $i->min_stock }}</small></div></div>
                <x-status :of="$i->status()"/>
            </div>
        @empty
            <div class="empty"><x-icon name="check"/><p>Semua barang di atas batas minimum.</p></div>
        @endforelse
    </div>

    <div class="card">
        <div class="card-h"><h3>Ringkasan Hari Ini</h3></div>
        <div class="line"><span>Barang masuk</span><b style="color:var(--ok)">+{{ $today['in'] }}</b></div>
        <div class="line"><span>Barang keluar</span><b style="color:var(--pri-h)">−{{ $today['out'] }}</b></div>
        <div class="line"><span>Stok aman</span><b>{{ $counts['aman'] }} barang</b></div>
        <a class="btn" href="{{ route('movements.index') }}" style="margin-top:16px;width:100%"><x-icon name="plus"/>Catat transaksi</a>
    </div>
</div>
@endsection
