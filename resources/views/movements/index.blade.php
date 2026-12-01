@extends('layouts.app')
@section('title', ($type === 'in' ? 'Barang Masuk' : 'Barang Keluar').' – WARESYNC')
@section('heading')
    <h1>{{ $type === 'in' ? 'Barang Masuk' : 'Barang Keluar' }}</h1>
    <p class="sub">Catat dan telusuri pergerakan stok.</p>
@endsection

@section('content')
<div class="tabs" role="tablist">
    <a href="{{ route('movements.index', ['type' => 'in']) }}" class="{{ $type === 'in' ? 'on in' : '' }}">Barang Masuk</a>
    <a href="{{ route('movements.index', ['type' => 'out']) }}" class="{{ $type === 'out' ? 'on out' : '' }}">Barang Keluar</a>
</div>

<div class="split" style="margin-top:10px">
    <div class="card">
        <h3>Transaksi baru</h3>
        <form method="POST" action="{{ route('movements.store') }}" id="trx-form" novalidate>
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <label for="moved_at">Tanggal</label>
            <input id="moved_at" name="moved_at" type="date" value="{{ old('moved_at', today()->toDateString()) }}" required>
            @error('moved_at')<p class="err" role="alert">{{ $message }}</p>@enderror

            <label for="item_id">Barang</label>
            <select id="item_id" name="item_id" required>
                @foreach ($items as $i)
                    <option value="{{ $i->id }}" data-stock="{{ $i->current_stock }}" data-unit="{{ $i->unit->name }}" data-name="{{ $i->name }}" @selected(old('item_id') == $i->id)>{{ $i->name }} ({{ $i->sku }})</option>
                @endforeach
            </select>

            <div class="field-row">
                <div>
                    <label for="quantity">Jumlah {{ $type === 'in' ? 'masuk' : 'keluar' }}</label>
                    <input id="quantity" name="quantity" type="number" min="1" step="1" value="{{ old('quantity') }}" required>
                </div>
                <div>
                    <label for="note">{{ $type === 'in' ? 'Catatan referensi' : 'Tujuan' }}</label>
                    <input id="note" name="note" maxlength="80" value="{{ old('note') }}">
                </div>
            </div>
            @error('quantity')<p class="err" role="alert">{{ $message }}</p>@enderror

            <div class="preview" id="pv" aria-live="polite"></div>
            <button class="btn" type="submit" style="width:100%;margin-top:16px">Tinjau &amp; simpan</button>
        </form>
    </div>

    <div class="card">
        <div class="card-h"><h3>Riwayat {{ $type === 'in' ? 'barang masuk' : 'barang keluar' }}</h3></div>
        <div class="wrap">
            <table>
                <tr><th>No. Transaksi</th><th>Tanggal</th><th>Barang</th><th class="num">Jumlah</th><th>{{ $type === 'in' ? 'Referensi' : 'Tujuan' }}</th><th>Petugas</th></tr>
                @forelse ($movements as $m)
                    <tr>
                        <td><small style="color:var(--t2)">{{ $m->number() }}</small></td>
                        <td>{{ $m->moved_at->format('d/m/Y') }}</td>
                        <td class="name">{{ $m->item->name }}</td>
                        <td class="num"><b style="color:{{ $type === 'in' ? 'var(--ok)' : 'var(--pri-h)' }}">{{ $type === 'in' ? '+' : '−' }}{{ $m->quantity }}</b> {{ $m->item->unit->name }}</td>
                        <td>{{ $m->note }}</td>
                        <td>{{ $m->user->name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty"><x-icon name="{{ $type }}"/><p>Belum ada transaksi {{ $type === 'in' ? 'barang masuk' : 'barang keluar' }}.</p></div></td></tr>
                @endforelse
            </table>
        </div>
        {{ $movements->links('pagination.gudang') }}
    </div>
</div>

<dialog id="confirm" aria-labelledby="cf-title">
    <h3 id="cf-title">Konfirmasi transaksi</h3>
    <p class="sub">Transaksi akan mengubah stok dan tercatat di riwayat.</p>
    <div class="sum">
        <div><span>Jenis</span><b id="s-type"></b></div>
        <div><span>Barang</span><b id="s-item"></b></div>
        <div><span>Jumlah</span><b id="s-qty"></b></div>
        <div><span>Stok setelah transaksi</span><b id="s-after"></b></div>
    </div>
    <div class="actions">
        <button type="button" class="btn sec" data-close>Kembali</button>
        <button type="button" class="btn" id="go">Konfirmasi &amp; simpan</button>
    </div>
</dialog>

<script>
(() => {
    const f = document.getElementById('trx-form'), sel = f.elements['item_id'], qty = f.elements['quantity'];
    const pv = document.getElementById('pv'), isIn = f.elements['type'].value === 'in';
    const calc = () => {
        const o = sel.selectedOptions[0], s = +o.dataset.stock, q = parseInt(qty.value, 10) || 0;
        return { o, s, q, after: isIn ? s + q : s - q };
    };
    const preview = () => {
        const { o, s, q, after } = calc();
        pv.style.color = after < 0 ? 'var(--bad)' : '';
        pv.textContent = `Stok saat ini ${s} ${o.dataset.unit}` + (q ? ` → setelah transaksi ${after} ${o.dataset.unit}` + (after < 0 ? ' (melebihi stok!)' : '') : '');
    };
    sel.addEventListener('change', preview); qty.addEventListener('input', preview); preview();

    f.addEventListener('submit', e => {
        e.preventDefault();
        if (!f.reportValidity()) return;
        const { o, q, after } = calc();
        if (after < 0) { preview(); qty.focus(); return; }
        document.getElementById('s-type').textContent = isIn ? 'Barang masuk' : 'Barang keluar';
        document.getElementById('s-item').textContent = o.dataset.name;
        document.getElementById('s-qty').textContent = `${q} ${o.dataset.unit}`;
        document.getElementById('s-after').textContent = `${after} ${o.dataset.unit}`;
        document.getElementById('confirm').showModal();
    });
    document.getElementById('go').addEventListener('click', () => f.submit());
})();
</script>
@endsection
