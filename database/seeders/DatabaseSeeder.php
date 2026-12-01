<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = $this->user('Admin Gudang', 'admin@waresync.id', 'admin');
        $this->user('Staff Gudang', 'staff@waresync.id', 'staff');

        $cat = collect(['Elektronik', 'Alat tulis', 'Kemasan', 'Kebersihan'])
            ->mapWithKeys(fn ($n) => [$n => Category::create(['name' => $n])->id]);
        $unit = collect(['Pcs', 'Box', 'Kg', 'Rim'])
            ->mapWithKeys(fn ($n) => [$n => Unit::create(['name' => $n])->id]);

        $rows = [
            ['Kabel LAN Cat6', 'ELK-001', 'Elektronik', 'Pcs', 120, 40],
            ['Baterai AA', 'ELK-002', 'Elektronik', 'Box', 60, 20],
            ['Kertas A4 80gsm', 'ATK-001', 'Alat tulis', 'Rim', 200, 60],
            ['Spidol Hitam', 'ATK-002', 'Alat tulis', 'Pcs', 90, 30],
            ['Kardus 40x30', 'KMS-001', 'Kemasan', 'Pcs', 300, 100],
            ['Lakban Bening', 'KMS-002', 'Kemasan', 'Pcs', 80, 25],
            ['Cairan Pel', 'KBR-001', 'Kebersihan', 'Kg', 50, 15],
        ];
        $items = [];
        foreach ($rows as [$name, $sku, $c, $u, $init, $min]) {
            $items[] = Item::create([
                'name' => $name, 'sku' => $sku, 'category_id' => $cat[$c], 'unit_id' => $unit[$u],
                'initial_stock' => $init, 'current_stock' => $init, 'min_stock' => $min,
            ]);
        }

        // [indeks barang, jenis, jumlah, hari lalu, catatan]
        $moves = [
            [0, 'in', 40, 9, 'PO-1182'], [2, 'out', 150, 8, 'Kantor cabang Solo'],
            [4, 'out', 215, 6, 'Pengiriman e-commerce'], [1, 'in', 10, 5, 'PO-1190'],
            [3, 'out', 65, 3, 'Divisi Marketing'], [6, 'out', 30, 2, 'Lantai 2'],
            [5, 'in', 20, 1, 'PO-1201'], [0, 'out', 75, 0, 'Proyek jaringan'],
        ];
        foreach ($moves as [$i, $type, $qty, $ago, $note]) {
            $items[$i]->current_stock += $type === 'in' ? $qty : -$qty;
            $items[$i]->save();
            StockMovement::create([
                'item_id' => $items[$i]->id, 'user_id' => $admin->id, 'type' => $type,
                'quantity' => $qty, 'moved_at' => today()->subDays($ago), 'note' => $note,
            ]);
        }
    }

    private function user(string $name, string $email, string $role): User
    {
        $u = new User();
        $u->forceFill(['name' => $name, 'email' => $email, 'password' => Hash::make('demo'), 'role' => $role])->save();

        return $u;
    }
}
