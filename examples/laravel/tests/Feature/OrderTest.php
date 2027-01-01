<?php

namespace Tests\Feature;

use App\Jobs\SendOrderEmail;
use App\Mail\OrderCreated;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_is_saved_and_stock_goes_down(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $coffee = Product::factory()->create(['price' => 18000, 'stock' => 5]);
        $tea = Product::factory()->create(['price' => 8000, 'stock' => 5]);

        $this->actingAs($user)->get(route('orders.create'))->assertOk()->assertSee('row-template', false);

        $input = ['items' => [['product_id' => $coffee->id, 'quantity' => 2], ['product_id' => $tea->id, 'quantity' => 1]]];
        $this->actingAs($user)->post(route('orders.store'), $input)->assertSessionHasNoErrors()->assertRedirect();

        $order = Order::sole();
        $this->assertEquals(44000, $order->total);
        $this->assertSame(3, $order->quantity);
        $this->assertSame('INV-'.now()->format('Ymd').'-0001', $order->number);
        $this->assertSame(3, $coffee->fresh()->stock);
        Queue::assertPushed(SendOrderEmail::class, 1);

        $this->actingAs($user)->post(route('orders.store'), ['items' => [['product_id' => $tea->id, 'quantity' => 1]]]);
        $this->assertSame('INV-'.now()->format('Ymd').'-0002', Order::latest('id')->first()->number);
    }

    public function test_everything_is_cancelled_when_stock_runs_out(): void
    {
        $coffee = Product::factory()->create(['stock' => 5]);
        $tea = Product::factory()->create(['name' => 'Teh', 'stock' => 1]);

        $input = ['items' => [['product_id' => $coffee->id, 'quantity' => 2], ['product_id' => $tea->id, 'quantity' => 2]]];
        $this->actingAs(User::factory()->create())->post(route('orders.store'), $input)->assertSessionHasErrors(['items' => 'Stok Teh tinggal 1.']);

        $this->assertSame(0, Order::count());
        $this->assertSame(5, $coffee->fresh()->stock);
    }

    public function test_email(): void
    {
        $order = Order::factory()->create(['total' => 44000]);

        $mail = new OrderCreated($order);
        $mail->assertSeeInHtml('Rp 44.000');
        $mail->assertHasSubject("Pesanan {$order->number}");

        Mail::fake();
        SendOrderEmail::dispatchSync($order);
        Mail::assertSent(OrderCreated::class, fn ($mail) => $mail->hasTo($order->user->email));
    }

    public function test_old_drafts_are_cancelled(): void
    {
        $old = Order::factory()->create(['status' => 'draft', 'created_at' => now()->subDays(5)]);
        $new = Order::factory()->create(['status' => 'draft']);

        $this->artisan('orders:cancel-old', ['--days' => 3])->expectsOutput('1 pesanan dibatalkan.')->assertSuccessful();

        $this->assertSame('cancelled', $old->fresh()->status);
        $this->assertSame('draft', $new->fresh()->status);
    }

    public function test_soft_delete(): void
    {
        $order = Order::factory()->create();
        $id = $order->id;

        $order->delete(); // hanya mengisi deleted_at
        $this->assertNull(Order::find($id));
        $this->assertSoftDeleted($order);

        $orders = Order::withTrashed()->get(); // semua, termasuk yang dihapus
        $this->assertCount(1, $orders);
        $orders = Order::onlyTrashed()->get(); // yang dihapus saja
        $this->assertCount(1, $orders);

        $order = Order::withTrashed()->findOrFail($id);
        $order->restore();
        $this->assertNotNull(Order::find($id));

        $order->forceDelete(); // benar-benar hilang
        $this->assertSame(0, Order::withTrashed()->count());
    }
}
