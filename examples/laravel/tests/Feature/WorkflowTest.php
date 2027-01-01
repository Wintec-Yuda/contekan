<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Document;
use App\Models\Order;
use App\Models\Product;
use App\Models\Room;
use App\Models\User;
use App\Repositories\ProductRepository;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\LazyLoadingViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['name' => 'Budi', 'email' => 'budi@example.com', 'role' => 'staff']);
    }

    public function test_stock_history(): void
    {
        $product = Product::factory()->create(['stock' => 10]);
        $url = "/products/{$product->id}/stock";
        $this->get($url)->assertRedirect('/login');

        $this->actingAs($this->user)->post($url, ['type' => 'in', 'quantity' => 5, 'note' => 'Kiriman'])->assertSessionHasNoErrors();
        $this->post($url, ['type' => 'out', 'quantity' => 12])->assertSessionHasNoErrors();
        $this->post($url, ['type' => 'out', 'quantity' => 4])->assertSessionHasErrors(['quantity' => 'Stok tinggal 3.']);
        $this->post($url, ['type' => 'lain', 'quantity' => 0])->assertSessionHasErrors(['type', 'quantity']);

        $this->assertSame(3, $product->fresh()->stock);
        $this->assertEquals([15, 3], $product->stockMovements()->orderBy('id')->pluck('stock_after')->all());
        $this->get($url)->assertOk()->assertSee('Kiriman')->assertSee('Budi');
    }

    public function test_booking_overlap(): void
    {
        $room = Room::create(['name' => 'Ruang A']);
        $other = Room::create(['name' => 'Ruang B']);
        $book = fn ($from, $to, $room) => $this->actingAs($this->user)->post('/bookings', [
            'room_id' => $room->id, 'starts_at' => "2035-01-10T{$from}", 'ends_at' => "2035-01-10T{$to}", 'purpose' => 'Rapat',
        ]);

        $book('09:00', '11:00', $room)->assertSessionHasNoErrors();
        foreach ([['08:00', '09:30'], ['10:00', '12:00'], ['09:30', '10:00'], ['08:00', '12:00'], ['09:00', '11:00']] as [$from, $to]) {
            $book($from, $to, $room)->assertSessionHasErrors('starts_at');
        }
        $book('11:00', '12:00', $room)->assertSessionHasNoErrors(); // menempel, tidak bentrok
        $book('08:00', '09:00', $room)->assertSessionHasNoErrors();
        $book('09:00', '11:00', $other)->assertSessionHasNoErrors();
        $book('12:00', '11:00', $other)->assertSessionHasErrors('ends_at');

        $this->assertDatabaseCount('bookings', 4);
        $this->get('/bookings')->assertOk()->assertSee('10-01-2035 09:00')->assertSee('Batalkan');
        $booking = Booking::first();
        $this->actingAs(User::factory()->create())->delete("/bookings/{$booking->id}")->assertForbidden();
        $this->actingAs($this->user)->delete("/bookings/{$booking->id}")->assertRedirect();
        $this->assertDatabaseCount('bookings', 3);
    }

    public function test_cart(): void
    {
        $coffee = Product::factory()->create(['name' => 'Kopi', 'price' => 18000, 'stock' => 5]);
        $tea = Product::factory()->create(['name' => 'Teh', 'price' => 8000, 'stock' => 5]);

        $this->actingAs($this->user)->get('/cart')->assertSee('masih kosong');
        $this->post("/cart/{$coffee->id}");
        $this->post("/cart/{$coffee->id}");
        $this->post("/cart/{$tea->id}")->assertSessionHas('cart', [$coffee->id => 2, $tea->id => 1]);
        $this->put("/cart/{$tea->id}", ['quantity' => 3])->assertRedirect('/cart');
        $this->get('/cart')->assertSee('Total: Rp 60.000')->assertSee('items[1][quantity]', false);
        $this->delete("/cart/{$tea->id}")->assertSessionHas('cart', [$coffee->id => 2]);

        $this->post('/orders', ['items' => [['product_id' => $coffee->id, 'quantity' => 2]]])->assertSessionMissing('cart');
        $this->assertEquals(36000, Order::first()->total);
    }

    public function test_activity_log(): void
    {
        $this->actingAs($this->user);
        $product = Product::factory()->create(['price' => 8000]);
        $product->update(['price' => 9000]);
        $product->update(['price' => 9000]); // tidak berubah, tidak dicatat
        $product->delete();

        $logs = ActivityLog::orderBy('id')->get();
        $this->assertSame(['created', 'updated', 'deleted'], $logs->pluck('action')->all());
        $this->assertEquals(['price' => ['old' => 8000, 'new' => 9000]], $logs[1]->changes);
        $this->assertTrue($logs[1]->user->is($this->user));

        $this->get('/activity-logs')->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/activity-logs')
            ->assertOk()->assertSee('price: 8000 → 9000')->assertSee('Menghapus Product');
    }

    public function test_notification(): void
    {
        $leave = $this->user->leaveRequests()->create(['start_date' => '2030-01-30', 'end_date' => '2030-02-01', 'reason' => 'Acara']);
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->put("/leave-requests/{$leave->id}/review", ['status' => 'approved'])->assertSessionHasNoErrors();

        $notification = $this->user->unreadNotifications()->first();
        $this->assertSame('Cuti kamu Disetujui', $notification->data['message']);
        $this->put("/notifications/{$notification->id}")->assertNotFound(); // milik orang lain

        $this->actingAs($this->user)->get('/notifications')->assertOk()->assertSee('● Cuti kamu Disetujui');
        $this->blade('<x-notification-bell />')->assertSee('(1)');
        $this->put("/notifications/{$notification->id}")->assertRedirect("/leave-requests/{$leave->id}");
        $this->assertSame(0, $this->user->unreadNotifications()->count());
        $notification->markAsUnread();
        $this->post('/notifications/read-all')->assertRedirect();
        $this->assertSame(0, $this->user->unreadNotifications()->count());
    }

    public function test_forgot_password(): void
    {
        Notification::fake();
        $this->get('/forgot-password')->assertOk();
        $this->post('/forgot-password', ['email' => 'tidakada@example.com'])->assertSessionHas('success');
        Notification::assertNothingSent();
        $this->post('/forgot-password', ['email' => 'budi@example.com'])->assertSessionHas('success');

        $token = null;
        Notification::assertSentTo($this->user, ResetPassword::class, function ($sent) use (&$token) {
            $token = $sent->token;

            return str_contains($sent->toMail($this->user)->actionUrl, '/reset-password/');
        });
        $this->get("/reset-password/{$token}?email=budi@example.com")->assertOk()->assertSee('budi@example.com');

        $input = ['token' => $token, 'email' => 'budi@example.com', 'password' => 'rahasia-baru', 'password_confirmation' => 'rahasia-baru'];
        $this->post('/reset-password', ['token' => 'salah'] + $input)->assertSessionHasErrors('email');
        $this->post('/reset-password', $input)->assertRedirect('/login');
        $this->assertTrue(Hash::check('rahasia-baru', $this->user->fresh()->password));
        $this->post('/reset-password', $input)->assertSessionHasErrors('email'); // hanya sekali pakai
    }

    public function test_private_documents(): void
    {
        Storage::fake('local');
        $files = [UploadedFile::fake()->create('kontrak.pdf', 20, 'application/pdf'), UploadedFile::fake()->image('ktp.jpg')];
        $this->actingAs($this->user)->post('/documents', ['files' => $files])->assertSessionHasNoErrors();
        $this->post('/documents', ['files' => [UploadedFile::fake()->create('jahat.php', 1, 'text/x-php')]])->assertSessionHasErrors('files.0');
        $this->post('/documents')->assertSessionHasErrors('files');

        $document = Document::first();
        Storage::disk('local')->assertExists($document->path);
        $this->get('/documents')->assertSee('kontrak.pdf')->assertSee('ktp.jpg');
        $this->get("/documents/{$document->id}")->assertDownload('kontrak.pdf');

        $other = User::factory()->create();
        $this->actingAs($other)->get("/documents/{$document->id}")->assertForbidden();
        $this->delete("/documents/{$document->id}")->assertForbidden();
        $this->actingAs($this->user)->delete("/documents/{$document->id}");
        Storage::disk('local')->assertMissing($document->path);
        $this->assertDatabaseCount('documents', 1);
    }

    public function test_repository(): void
    {
        Product::factory()->create(['name' => 'Roti', 'stock' => 0]);
        Product::factory()->create(['stock' => 50]);
        $this->getJson('/products/low-stock')->assertOk()->assertJsonCount(1)->assertJsonPath('0.name', 'Roti');

        $this->mock(ProductRepository::class)->shouldReceive('lowStock')->with(5)->andReturn(collect([['name' => 'Palsu']]));
        $this->getJson('/products/low-stock')->assertJsonPath('0.name', 'Palsu');
    }

    public function test_plugins_page(): void
    {
        $product = Product::factory()->create(['name' => 'Kopi']);
        $this->get('/products/plugins')->assertOk()->assertSee('data-confirm="Hapus Kopi?"', false);
        $this->delete("/products/{$product->id}")->assertRedirect();
    }

    public function test_debugging(): void
    {
        Product::factory()->count(3)->create();
        $id = Product::first()->id;

        Log::shouldReceive('info')->once();
        Log::info('Stok diubah', ['product_id' => $id, 'stock' => 5]);

        DB::enableQueryLog();
        $products = Product::with('category')->get();
        $names = $products->map(fn ($product) => $product->category->name);
        $queries = DB::getQueryLog();
        $this->assertCount(2, $queries);
        $this->assertCount(3, $names);

        $sql = Product::where('stock', '>', 0)->toSql(); // nilainya masih tanda tanya
        $this->assertStringContainsString('> ?', $sql);
    }

    public function test_lazy_loading_can_be_forbidden(): void
    {
        Product::factory()->count(2)->create();
        Model::preventLazyLoading();

        try {
            $this->expectException(LazyLoadingViolationException::class);
            Product::all()->first()->category;
        } finally {
            Model::preventLazyLoading(false);
        }
    }

    public function test_cache(): void
    {
        Category::factory()->create(['name' => 'Minuman']);

        // disimpan 10 menit, query hanya jalan sekali
        $categories = Cache::remember('categories', now()->addMinutes(10), fn () => Category::orderBy('name')->pluck('name', 'id')->all());

        Category::query()->update(['name' => 'Baru']);
        $again = Cache::remember('categories', now()->addMinutes(10), fn () => Category::orderBy('name')->pluck('name', 'id')->all());
        $this->assertSame($categories, $again);

        Cache::forget('categories'); // panggil setelah datanya diubah
        $this->assertNull(Cache::get('categories'));
    }
}
