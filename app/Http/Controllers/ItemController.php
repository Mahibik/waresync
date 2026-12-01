<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $per = in_array((int) $request->per, [10, 25, 50], true) ? (int) $request->per : 10;

        $items = Item::with(['category', 'unit'])
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%{$v}%")->orWhere('sku', 'like', "%{$v}%")))
            ->when($request->kategori, fn ($q, $v) => $q->where('category_id', $v))
            ->when($request->status, fn ($q, $v) => match ($v) {
                'aman' => $q->whereColumn('current_stock', '>', 'min_stock'),
                'menipis' => $q->where('current_stock', '>', 0)->whereColumn('current_stock', '<=', 'min_stock'),
                'habis' => $q->where('current_stock', 0),
                default => $q,
            })
            ->orderBy('name')
            ->paginate($per)
            ->withQueryString();

        return view('items.index', [
            'items' => $items,
            'counts' => Item::counts(),
            'categories' => Category::orderBy('name')->get(),
            'units' => Unit::orderBy('name')->get(),
            'per' => $per,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'sku' => ['required', 'string', 'max:40', 'unique:items,sku'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'initial_stock' => ['nullable', 'integer', 'min:0'],
            'min_stock' => ['nullable', 'integer', 'min:0'],
        ], [
            'sku.unique' => 'SKU sudah dipakai barang lain.',
            'name.required' => 'Nama dan SKU wajib diisi.',
            'sku.required' => 'Nama dan SKU wajib diisi.',
        ]);

        $data['sku'] = strtoupper($data['sku']);
        $data['initial_stock'] ??= 0;
        $data['min_stock'] ??= 10;
        $data['current_stock'] = $data['initial_stock'];

        Item::create($data);

        return back()->with('ok', 'Barang ditambahkan');
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'sku' => ['required', 'string', 'max:40', Rule::unique('items', 'sku')->ignore($item->id)],
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'min_stock' => ['nullable', 'integer', 'min:0'],
        ], [
            'sku.unique' => 'SKU sudah dipakai barang lain.',
            'name.required' => 'Nama dan SKU wajib diisi.',
            'sku.required' => 'Nama dan SKU wajib diisi.',
        ]);

        $data['sku'] = strtoupper($data['sku']);
        $data['min_stock'] ??= $item->min_stock;
        $item->update($data);

        return back()->with('ok', 'Barang diperbarui');
    }

    public function destroy(Item $item)
    {
        if ($item->movements()->exists()) {
            return back()->with('err', 'Barang punya riwayat transaksi, tidak bisa dihapus.');
        }

        $item->delete();

        return back()->with('ok', 'Barang dihapus');
    }
}
