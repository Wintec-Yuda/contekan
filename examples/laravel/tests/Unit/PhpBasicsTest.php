<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class PhpBasicsTest extends TestCase
{
    public function test_arrays(): void
    {
        // daftar: dibaca dengan nomor, mulai dari 0
        $names = ['Kopi', 'Teh'];
        $names[] = 'Roti'; // tambah di belakang
        $first = $names[0]; // Kopi
        $total = count($names); // 3

        // pakai kunci: dibaca dengan nama
        $product = ['name' => 'Kopi', 'price' => 18000];
        $product['stock'] = 5; // tambah atau ubah
        $price = $product['price']; // 18000
        unset($product['stock']); // hapus

        $this->assertSame(['Kopi', 3, 18000], [$first, $total, $price]);
        $this->assertSame(['name', 'price'], array_keys($product));

        // array berisi array, seperti tabel
        $products = [
            ['name' => 'Kopi', 'price' => 18000],
            ['name' => 'Teh', 'price' => 8000],
        ];
        $name = $products[1]['name']; // Teh

        $this->assertSame('Teh', $name);

        $total = 0;
        foreach ($products as $index => $product) {
            $number = $index + 1;
            $total += $product['price'];
        }

        $this->assertSame([2, 26000], [$number, $total]);

        $names = array_column($products, 'name'); // ['Kopi', 'Teh']
        $cheap = array_filter($products, fn ($product) => $product['price'] < 10000);
        $prices = array_map(fn ($product) => $product['price'] * 2, $products); // [36000, 16000]
        usort($products, fn ($a, $b) => $a['price'] <=> $b['price']); // termurah dulu

        $this->assertSame(['Kopi', 'Teh'], $names);
        $this->assertSame('Teh', array_values($cheap)[0]['name']);
        $this->assertSame([36000, 16000], $prices);
        $this->assertSame('Teh', $products[0]['name']);
        $this->assertSame([1, 2, 3], [...[1, 2], 3]);
        $this->assertTrue(in_array('Kopi', ['Kopi', 'Teh'], true));
        $this->assertSame(30, array_sum([10, 20]));
        $this->assertSame(['a' => 1, 'b' => 3], array_merge(['a' => 1, 'b' => 2], ['b' => 3]));
    }

    public function test_short_syntax(): void
    {
        $user = null;
        $input = ['page' => '', 'name' => 'Kopi'];

        $this->assertSame('Tamu', $user?->name ?? 'Tamu');
        $this->assertSame('', $input['page'] ?? 1);
        $this->assertSame(1, $input['page'] ?: 1);
        $this->assertSame('Habis', 0 > 0 ? 'Ada' : 'Habis');
        $this->assertTrue('5' == 5);
        $this->assertFalse('5' === 5);
        $this->assertSame('Halo Kopi', "Halo {$input['name']}");
        $this->assertSame(0.1 + 0.2 === 0.3, false);

        $status = 'paid';
        $label = match ($status) {
            'draft' => 'Belum dibayar',
            'paid' => 'Lunas',
            default => 'Tidak dikenal',
        };

        $this->assertSame('Lunas', $label);
    }

    public function test_functions_and_classes(): void
    {
        // fungsi biasa: variabel luar harus dimasukkan dengan use
        $discount = 1000;
        $withUse = function (int $price) use ($discount) {
            return $price - $discount;
        };

        // fungsi singkat: variabel luar langsung terbaca, hanya satu baris
        $short = fn (int $price) => $price - $discount;

        $this->assertSame([7000, 7000], [$withUse(8000), $short(8000)]);

        $cart = new Cart('Budi');
        $cart->add(18000)->add(8000);

        $this->assertSame(26000, $cart->total());
        $this->assertSame('Budi', $cart->owner);
        $this->assertSame(11, Cart::TAX);
        $this->assertSame('Tamu', Cart::guest()->owner);
    }
}

class Cart
{
    const TAX = 11; // tetap, dibaca dengan Cart::TAX

    private array $prices = []; // hanya bisa dipakai di dalam class ini

    public function __construct(public string $owner) {} // otomatis jadi $this->owner

    public static function guest(): self
    {
        return new self('Tamu');
    }

    public function add(int $price): static
    {
        $this->prices[] = $price;

        return $this; // supaya bisa disambung: add(...)->add(...)
    }

    public function total(): int
    {
        return array_sum($this->prices);
    }
}
