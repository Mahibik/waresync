<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WaresyncTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'staff'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function item(int $stock = 10): Item
    {
        return Item::create([
            'name' => 'Kabel LAN', 'sku' => 'ELK-001',
            'category_id' => Category::create(['name' => 'Elektronik'])->id,
            'unit_id' => Unit::create(['name' => 'Pcs'])->id,
            'initial_stock' => $stock, 'current_stock' => $stock, 'min_stock' => 2,
        ]);
    }

    private function move(User $by, Item $item, string $type, int $qty)
    {
        return $this->actingAs($by)->post(route('movements.store'), [
            'type' => $type, 'moved_at' => today()->toDateString(), 'item_id' => $item->id, 'quantity' => $qty, 'note' => 'uji',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_login_and_wrong_password(): void
    {
        $u = $this->user();
        $this->post(route('login.store'), ['email' => $u->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post(route('login.store'), ['email' => $u->email, 'password' => 'password'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($u);
    }

    public function test_staff_cannot_open_admin_pages(): void
    {
        $staff = $this->user('staff');
        $this->actingAs($staff)->get(route('master.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('users.index'))->assertForbidden();
        $this->actingAs($staff)->post(route('items.store'), [])->assertForbidden();
    }

    public function test_all_pages_render(): void
    {
        $admin = $this->user('admin');
        $this->item();
        foreach (['dashboard', 'items.index', 'movements.index', 'reports.index', 'master.index', 'users.index'] as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }
        $this->actingAs($this->user('staff'))->get(route('items.index'))->assertOk();
    }

    public function test_stock_in_increases_stock(): void
    {
        $item = $this->item(10);
        $this->move($this->user(), $item, 'in', 5)->assertRedirect();
        $this->assertSame(15, $item->fresh()->current_stock);
        $this->assertDatabaseCount('stock_movements', 1);
    }

    public function test_stock_out_is_rejected_when_exceeding_stock(): void
    {
        $item = $this->item(10);
        $this->move($this->user(), $item, 'out', 11)->assertSessionHasErrors('quantity');
        $this->assertSame(10, $item->fresh()->current_stock);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_stock_out_within_stock_reduces_it(): void
    {
        $item = $this->item(10);
        $this->move($this->user(), $item, 'out', 4)->assertRedirect();
        $this->assertSame(6, $item->fresh()->current_stock);
    }

    public function test_item_with_history_cannot_be_deleted(): void
    {
        $item = $this->item(10);
        $admin = $this->user('admin');
        $this->move($admin, $item, 'in', 1);
        $this->actingAs($admin)->delete(route('items.destroy', $item))->assertSessionHas('err');
        $this->assertDatabaseHas('items', ['id' => $item->id]);
    }

    public function test_admin_cannot_delete_or_demote_self(): void
    {
        $admin = $this->user('admin');
        $this->actingAs($admin)->delete(route('users.destroy', $admin))->assertSessionHas('err');
        $this->actingAs($admin)->put(route('users.update', $admin), ['name' => 'A', 'email' => $admin->email, 'role' => 'staff'])->assertSessionHas('err');
        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_registration_is_disabled_by_default_and_works_when_enabled(): void
    {
        config(['waresync.registration' => false]);
        $this->get(route('register'))->assertNotFound();

        config(['waresync.registration' => true]);
        $this->post(route('register.store'), [
            'name' => 'Budi', 'email' => 'budi@example.com', 'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123', 'terms' => '1',
        ])->assertRedirect(route('dashboard'));
        $this->assertSame('staff', User::where('email', 'budi@example.com')->first()->role);
    }

    public function test_report_csv_export_downloads(): void
    {
        $this->item();
        $res = $this->actingAs($this->user())->get(route('reports.index', ['export' => 'stok']));
        $res->assertOk();
        $this->assertStringContainsString('text/csv', $res->headers->get('Content-Type'));
    }
}
