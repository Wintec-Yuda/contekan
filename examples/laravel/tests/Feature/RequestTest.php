<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RequestTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/greet/{name}', fn (string $name) => "Halo {$name}");
        Route::get('/archive/{year?}', fn (int $year = 2027) => $year); // tanda ? berarti boleh tidak ditulis
        Route::get('/invoices/{id}', fn (int $id) => $id)->whereNumber('id'); // selain angka: 404

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/stats', fn () => 'Statistik')->name('stats'); // alamat /admin/stats, nama admin.stats
        });

        Route::post('/inspect', function (Request $request) {
            return [
                'name' => $request->input('name'),
                'page' => $request->input('page', 1), // 1 kalau tidak dikirim
                'sort' => $request->query('sort'), // hanya dari alamat
                'only' => $request->only(['name', 'stock']),
                'filled' => $request->filled('note'),
                'active' => $request->boolean('active'), // on, 1, dan true jadi true
                'stock' => $request->integer('stock'),
            ];
        });
    }

    public function test_routes(): void
    {
        $this->get('/greet/Budi')->assertSee('Halo Budi');
        $this->get('/archive')->assertSee('2027');
        $this->get('/archive/2025')->assertSee('2025');
        $this->get('/invoices/7')->assertOk();
        $this->get('/invoices/abc')->assertNotFound();
        $this->get('/admin/stats')->assertOk();
    }

    public function test_reading_input(): void
    {
        $this->postJson('/inspect?sort=price', ['name' => 'Kopi', 'stock' => '5', 'note' => '', 'active' => 'on'])->assertOk()->assertExactJson([
            'name' => 'Kopi',
            'page' => 1,
            'sort' => 'price',
            'only' => ['name' => 'Kopi', 'stock' => '5'],
            'filled' => false,
            'active' => true,
            'stock' => 5,
        ]);
    }
}
