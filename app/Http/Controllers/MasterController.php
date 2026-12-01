<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MasterController extends Controller
{
    public function index()
    {
        return view('master.index', [
            'categories' => Category::orderBy('name')->get(),
            'units' => Unit::orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => ['required', 'string', 'max:60', 'unique:categories,name']], [
            'name.required' => 'Isi nama kategori terlebih dulu.', 'name.unique' => 'Nama sudah ada.',
        ]);
        Category::create($request->only('name'));

        return back()->with('ok', 'Kategori ditambahkan');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->items()->exists()) {
            return back()->with('err', 'Kategori masih dipakai barang, tidak bisa dihapus.');
        }
        $category->delete();

        return back()->with('ok', 'Kategori dihapus');
    }

    public function storeUnit(Request $request)
    {
        $request->validate(['name' => ['required', 'string', 'max:30', 'unique:units,name']], [
            'name.required' => 'Isi nama satuan terlebih dulu.', 'name.unique' => 'Nama sudah ada.',
        ]);
        Unit::create($request->only('name'));

        return back()->with('ok', 'Satuan ditambahkan');
    }

    public function destroyUnit(Unit $unit)
    {
        if ($unit->items()->exists()) {
            return back()->with('err', 'Satuan masih dipakai barang, tidak bisa dihapus.');
        }
        $unit->delete();

        return back()->with('ok', 'Satuan dihapus');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate(['name' => ['required', 'string', 'max:60', Rule::unique('categories', 'name')->ignore($category->id)]], [
            'name.required' => 'Isi nama kategori terlebih dulu.', 'name.unique' => 'Nama kategori sudah ada.',
        ]);
        $category->update($request->only('name'));

        return back()->with('ok', 'Kategori diperbarui');
    }

    public function updateUnit(Request $request, Unit $unit)
    {
        $request->validate(['name' => ['required', 'string', 'max:30', Rule::unique('units', 'name')->ignore($unit->id)]], [
            'name.required' => 'Isi nama satuan terlebih dulu.', 'name.unique' => 'Nama satuan sudah ada.',
        ]);
        $unit->update($request->only('name'));

        return back()->with('ok', 'Satuan diperbarui');
    }
}
