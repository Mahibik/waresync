<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MovementController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type') === 'out' ? 'out' : 'in';

        return view('movements.index', [
            'type' => $type,
            'items' => Item::with('unit')->orderBy('name')->get(),
            'movements' => StockMovement::with(['item.unit', 'user'])->where('type', $type)->latest('moved_at')->latest('id')->paginate(15),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:in,out'],
            'moved_at' => ['required', 'date'],
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:80'],
        ], [
            'quantity.required' => 'Isi jumlah dengan angka lebih dari 0.',
            'quantity.min' => 'Isi jumlah dengan angka lebih dari 0.',
            'moved_at.required' => 'Pilih tanggal transaksi.',
        ]);

        // TRX-3 + TRX-4: kunci baris barang, tolak jika stok kurang, lalu perbarui stok.
        DB::transaction(function () use ($data, $request) {
            $item = Item::with('unit')->lockForUpdate()->findOrFail($data['item_id']);

            if ($data['type'] === 'out' && $data['quantity'] > $item->current_stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$item->name} hanya {$item->current_stock} {$item->unit->name}. Kurangi jumlah keluar.",
                ]);
            }

            $item->current_stock += $data['type'] === 'in' ? $data['quantity'] : -$data['quantity'];
            $item->save();

            StockMovement::create([
                'item_id' => $item->id,
                'user_id' => $request->user()->id,
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'moved_at' => $data['moved_at'],
                'note' => $data['note'] ?: '-',
            ]);
        });

        return redirect()
            ->route('movements.index', ['type' => $data['type']])
            ->with('ok', $data['type'] === 'in' ? 'Barang masuk disimpan' : 'Barang keluar disimpan');
    }
}
