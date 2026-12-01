@extends('layouts.app')
@section('title', 'Pengguna – WARESYNC')
@section('heading')
    <h1>Pengguna</h1>
    <p class="sub">Kelola akun Admin dan Staff gudang.</p>
@endsection

@section('content')
@include('partials.errors')
<div style="display:flex;justify-content:flex-end;margin:-8px 0 14px">
    <button type="button" class="btn" data-open="user-dialog"><x-icon name="plus"/>Tambah Pengguna</button>
</div>

<div class="card">
    <div class="wrap">
        <table>
            <tr><th>Nama</th><th>Email</th><th>Peran</th><th class="num">Aksi</th></tr>
            @foreach ($users as $u)
                <tr>
                    <td class="name">{{ $u->name }} @if ($u->id === auth()->id())<small>(Anda)</small>@endif</td>
                    <td>{{ $u->email }}</td>
                    <td><span class="b {{ $u->role === 'admin' ? 'b-info' : 'b-gray' }}">{{ $u->role === 'admin' ? 'Admin' : 'Staff' }}</span></td>
                    <td class="num"><div class="acts">
                        <button type="button" class="btn ico edit" title="Edit {{ $u->name }}" aria-label="Edit {{ $u->name }}" data-edit-user data-action="{{ route('users.update', $u) }}" data-name="{{ $u->name }}" data-email="{{ $u->email }}" data-role="{{ $u->role }}"><x-icon name="pencil"/></button>
                        @if ($u->id !== auth()->id())
                            <button type="button" class="btn ico" title="Hapus {{ $u->name }}" aria-label="Hapus {{ $u->name }}" data-del data-name="{{ $u->name }}" data-action="{{ route('users.destroy', $u) }}"><x-icon name="trash"/></button>
                        @endif
                    </div></td>
                </tr>
            @endforeach
        </table>
    </div>
</div>

<dialog id="user-dialog" aria-labelledby="user-title">
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <h3 id="user-title">Tambah Pengguna</h3>
        <label for="un">Nama</label><input id="un" name="name" value="{{ old('name') }}" required>
        <label for="ue">Email</label><input id="ue" name="email" type="email" value="{{ old('email') }}" required autocomplete="off">
        <div class="field-row">
            <div><label for="ur">Peran</label><select id="ur" name="role"><option value="staff" @selected(old('role') === 'staff')>Staff gudang</option><option value="admin" @selected(old('role') === 'admin')>Admin</option></select></div>
            <div><label for="up">Kata sandi</label><input id="up" name="password" type="password" minlength="8" required autocomplete="new-password"></div>
        </div>
        @if (! old('_edit'))@foreach ($errors->all() as $m)<p class="err" role="alert">{{ $m }}</p>@endforeach
@endif
        <div class="actions">
            <button type="button" class="btn sec" data-close>Batal</button>
            <button type="submit" class="btn">Simpan pengguna</button>
        </div>
    </form>
</dialog>

<dialog id="edit-dialog" aria-labelledby="edit-title">
    <form method="POST" id="edit-form">
        @csrf @method('PUT')
        <input type="hidden" name="_edit" value="1">
        <h3 id="edit-title">Edit Pengguna</h3>
        <label for="en">Nama</label><input id="en" name="name" required>
        <label for="ee">Email</label><input id="ee" name="email" type="email" required autocomplete="off">
        <div class="field-row">
            <div><label for="er">Peran</label><select id="er" name="role"><option value="staff">Staff gudang</option><option value="admin">Admin</option></select></div>
            <div><label for="ep">Kata sandi baru</label><input id="ep" name="password" type="password" minlength="8" placeholder="Kosongkan jika tetap" autocomplete="new-password"></div>
        </div>
        <div class="actions">
            <button type="button" class="btn sec" data-close>Batal</button>
            <button type="submit" class="btn">Simpan perubahan</button>
        </div>
    </form>
</dialog>
<script>
document.addEventListener('click', e => {
    const b = e.target.closest('[data-edit-user]');
    if (!b) return;
    const d = b.dataset;
    document.getElementById('edit-form').action = d.action;
    document.getElementById('en').value = d.name;
    document.getElementById('ee').value = d.email;
    document.getElementById('er').value = d.role;
    document.getElementById('ep').value = '';
    document.getElementById('edit-dialog').showModal();
});
</script>
@if ($errors->any() && ! old('_edit'))<script>document.getElementById('user-dialog').showModal()</script>@endif
@endsection
