@extends('layouts.app')
@section('title', 'Master Data – WARESYNC')
@section('heading')
    <h1>Master Data</h1>
    <p class="sub">Kelola kategori dan satuan barang.</p>
@endsection

@section('content')
@include('partials.errors')
<div class="two">
    @foreach ([['Kategori', $categories, 'master.categories'], ['Satuan', $units, 'master.units']] as [$title, $list, $route])
        <div class="card">
            <div class="card-h"><h3>{{ $title }}</h3><small>{{ $list->count() }} data</small></div>
            <form method="POST" action="{{ route($route.'.store') }}" style="display:flex;gap:10px">
                @csrf
                <input type="hidden" name="_section" value="{{ $route }}">
                <input name="name" placeholder="Tambah {{ strtolower($title) }}" aria-label="Tambah {{ strtolower($title) }}" value="{{ old('_section') === $route ? old('name') : '' }}">
                <button class="btn" type="submit"><x-icon name="plus"/>Tambah</button>
            </form>
            @if ($errors->has('name') && old('_section') === $route)<p class="err" role="alert">{{ $errors->first('name') }}</p>@endif
            <div style="margin-top:10px">
                @forelse ($list as $row)
                    <div class="line">
                        <span>{{ $row->name }}</span>
                        <div class="acts">
                            <button type="button" class="btn ico edit" title="Edit {{ $row->name }}" aria-label="Edit {{ $row->name }}" data-edit data-title="{{ $title }}" data-name="{{ $row->name }}" data-action="{{ route($route.'.update', $row) }}"><x-icon name="pencil"/></button>
                            <button type="button" class="btn ico" title="Hapus {{ $row->name }}" aria-label="Hapus {{ $row->name }}" data-del data-name="{{ $row->name }}" data-action="{{ route($route.'.destroy', $row) }}"><x-icon name="trash"/></button>
                        </div>
                    </div>
                @empty
                    <div class="empty"><x-icon name="tag"/><p>Belum ada data.</p></div>
                @endforelse
            </div>
        </div>
    @endforeach
</div>

<dialog id="edit-dialog" aria-labelledby="edit-title">
    <form method="POST" id="edit-form">
        @csrf @method('PUT')
        <input type="hidden" name="_edit" value="1">
        <h3 id="edit-title">Edit</h3>
        <label for="edit-name">Nama</label>
        <input id="edit-name" name="name" required maxlength="60">
        <div class="actions">
            <button type="button" class="btn sec" data-close>Batal</button>
            <button type="submit" class="btn">Simpan perubahan</button>
        </div>
    </form>
</dialog>
<script>
document.addEventListener('click', e => {
    const b = e.target.closest('[data-edit]');
    if (!b) return;
    document.getElementById('edit-form').action = b.dataset.action;
    document.getElementById('edit-title').textContent = 'Edit ' + b.dataset.title.toLowerCase();
    document.getElementById('edit-name').value = b.dataset.name;
    document.getElementById('edit-dialog').showModal();
});
</script>
@endsection
