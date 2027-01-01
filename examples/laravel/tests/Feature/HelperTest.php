<?php

namespace Tests\Feature;

use App\Services\ExchangeRate;
use Carbon\Carbon;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class HelperTest extends TestCase
{
    public function test_strings_and_numbers(): void
    {
        $this->assertSame('kopi-susu-gula-aren', Str::slug('Kopi Susu Gula Aren'));
        $this->assertSame('Kopi Su...', Str::limit('Kopi Susu Gula Aren', 7));
        $this->assertSame('Kopi Susu', Str::title('kopi susu'));
        $this->assertTrue(Str::contains('kopi susu', 'susu'));
        $this->assertSame(['a', 'b'], explode(',', 'a,b'));
        $this->assertSame('a, b', implode(', ', ['a', 'b']));
        $this->assertSame('0007', str_pad(7, 4, '0', STR_PAD_LEFT));
        $this->assertSame('18.000', number_format(18000, 0, ',', '.'));
        $this->assertSame(18000, (int) preg_replace('/\D/', '', 'Rp 18.000'));
        $this->assertSame(3.0, ceil(5 / 2));
        $this->assertSame(1, 5 % 2);
    }

    public function test_dates(): void
    {
        $date = Carbon::parse('2027-01-31 14:30');

        $this->assertSame('31-01-2027 14:30', $date->format('d-m-Y H:i'));
        $this->assertSame('31 Januari 2027', $date->locale('id')->translatedFormat('d F Y'));
        $this->assertSame('2027-02-07', $date->copy()->addDays(7)->toDateString());
        $this->assertSame('2027-02-28', $date->copy()->addMonthNoOverflow()->toDateString());
        $this->assertSame('2027-01-01', $date->copy()->startOfMonth()->toDateString());
        $this->assertSame('2027-01-31', Carbon::createFromFormat('d/m/Y', '31/01/2027')->toDateString());
        $this->assertEquals(30, Carbon::parse('2027-01-01')->diffInDays('2027-01-31'));
        $this->assertTrue($date->isBefore('2027-02-01'));
    }

    public function test_collections(): void
    {
        $items = collect([
            ['name' => 'Kopi', 'type' => 'Minuman', 'price' => 18000],
            ['name' => 'Teh', 'type' => 'Minuman', 'price' => 8000],
            ['name' => 'Roti', 'type' => 'Makanan', 'price' => 15000],
        ]);

        $this->assertSame(['Kopi', 'Teh', 'Roti'], $items->pluck('name')->all());
        $this->assertSame(['Kopi', 'Roti'], $items->where('price', '>', 10000)->pluck('name')->all());
        $this->assertSame(['Teh', 'Roti', 'Kopi'], $items->sortBy('price')->pluck('name')->all());
        $this->assertSame(41000, $items->sum('price'));
        $this->assertSame(['Minuman' => 26000, 'Makanan' => 15000], $items->groupBy('type')->map->sum('price')->all());
        $this->assertSame(['KOPI', 'TEH', 'ROTI'], $items->map(fn ($item) => strtoupper($item['name']))->all());
        $this->assertSame('Kopi', $items->firstWhere('price', 18000)['name']);
        $this->assertSame(['Teh', 'Roti'], $items->reject(fn ($item) => $item['name'] === 'Kopi')->pluck('name')->values()->all());
    }

    public function test_calling_another_api(): void
    {
        Http::fake(['*' => Http::sequence()->push(['rates' => ['IDR' => 16000]])->whenEmpty(Http::response([], 500))]);

        $rate = new ExchangeRate;
        $this->assertSame(16000.0, $rate->toRupiah('USD'));
        $this->assertSame(16000.0, $rate->toRupiah('USD')); // dari cache
        Http::assertSentCount(1);

        $this->expectException(RequestException::class);
        $rate->toRupiah('EUR');
    }
}
