<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['users' => User::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'role' => ['required', 'in:admin,staff'],
            'password' => ['required', Password::min(8)],
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $user = new User();
        $user->forceFill([
            'name' => $data['name'], 'email' => $data['email'],
            'role' => $data['role'], 'password' => Hash::make($data['password']),
        ])->save();

        return back()->with('ok', 'Pengguna ditambahkan');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'in:admin,staff'],
            'password' => ['nullable', Password::min(8)],
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        if ($user->id === $request->user()->id && $data['role'] !== 'admin') {
            return back()->with('err', 'Anda tidak dapat menurunkan peran akun sendiri.');
        }

        $user->forceFill(['name' => $data['name'], 'email' => $data['email'], 'role' => $data['role']]);
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return back()->with('ok', 'Pengguna diperbarui');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('err', 'Anda tidak dapat menghapus akun sendiri.');
        }
        if (StockMovement::where('user_id', $user->id)->exists()) {
            return back()->with('err', 'Pengguna punya riwayat transaksi, tidak bisa dihapus.');
        }

        $user->delete();

        return back()->with('ok', 'Pengguna dihapus');
    }
}
