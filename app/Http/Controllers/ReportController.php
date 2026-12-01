<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'item_id' => ['nullable', 'exists:items,id'],
            'type' => ['nullable', 'in:in,out'],
            'export' => ['nullable', 'in:stok,mutasi'],
        ], ['to.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.']);

        $from = Carbon::parse($request->from ?: today()->subDays(29))->toDateString();
        $to = Carbon::parse($request->to ?: today())->toDateString();
        $itemId = $request->item_id;
        $type = $request->type;

        // Dasar untuk ringkasan (abaikan filter jenis agar masuk & keluar tetap terlihat)
        $scope = fn () => StockMovement::whereBetween('moved_at', [$from, $to])
            ->when($itemId, fn ($q, $v) => $q->where('item_id', $v));
        $list = fn () => $scope()->when($type, fn ($q, $v) => $q->where('type', $v))
            ->with(['item.unit', 'user'])->orderByDesc('moved_at')->orderByDesc('id');

        $stock = Item::with(['category', 'unit'])
            ->withSum(['movements as in_qty' => fn ($q) => $q->where('type', 'in')->whereBetween('moved_at', [$from, $to])], 'quantity')
            ->withSum(['movements as out_qty' => fn ($q) => $q->where('type', 'out')->whereBetween('moved_at', [$from, $to])], 'quantity')
            ->when($itemId, fn ($q, $v) => $q->where('id', $v))
            ->orderBy('name')->get();

        if ($request->export === 'stok') {
            return $this->csv('stok', ['SKU', 'Nama Barang', 'Kategori', 'Satuan', "Masuk ($from s/d $to)", "Keluar ($from s/d $to)", 'Stok Saat Ini', 'Stok Minimum', 'Status'],
                $stock->map(fn ($i) => [$i->sku, $i->name, $i->category->name, $i->unit->name, (int) $i->in_qty, (int) $i->out_qty, $i->current_stock, $i->min_stock, ucfirst($i->status())]));
        }
        if ($request->export === 'mutasi') {
            return $this->csv('mutasi', ['No. Transaksi', 'Tanggal', 'Jenis', 'SKU', 'Barang', 'Jumlah', 'Satuan', 'Referensi / Tujuan', 'Petugas'],
                $list()->get()->map(fn ($m) => [$m->number(), $m->moved_at->format('Y-m-d'), $m->type === 'in' ? 'Masuk' : 'Keluar', $m->item->sku, $m->item->name, $m->quantity, $m->item->unit->name, $m->note, $m->user->name]));
        }

        return view('reports.index', [
            'from' => $from, 'to' => $to, 'itemId' => $itemId, 'type' => $type,
            'items' => Item::orderBy('name')->get(['id', 'name']),
            'stock' => $stock,
            'movements' => $list()->paginate(15)->withQueryString(),
            'totalIn' => (int) $scope()->where('type', 'in')->sum('quantity'),
            'totalOut' => (int) $scope()->where('type', 'out')->sum('quantity'),
            'trxCount' => $scope()->count(),
        ]);
    }

    private function csv(string $name, array $head, iterable $rows)
    {
        // Awalan = + - @ diberi tanda ' agar tidak dibaca sebagai rumus di Excel.
        $safe = fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v;

        return response()->streamDownload(function () use ($head, $rows, $safe) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $head, ',', '"', '');
            foreach ($rows as $row) {
                fputcsv($out, array_map($safe, $row), ',', '"', '');
            }
            fclose($out);
        }, "waresync-{$name}-".today()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
