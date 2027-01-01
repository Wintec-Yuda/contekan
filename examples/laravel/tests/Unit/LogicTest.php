<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class LogicTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        ob_start();
        require_once __DIR__.'/../Support/logic.php';
        ob_end_clean();
    }

    public function test_logic(): void
    {
        $this->assertSame([1, 2, 'Fizz', 4, 'Buzz'], fizzBuzz(5));
        $this->assertSame('FizzBuzz', fizzBuzz(15)[14]);
        $this->assertTrue(isPalindrome('Kasur ini rusak'));
        $this->assertFalse(isPalindrome('Kopi'));
        $this->assertSame('ipok', reverseText('kopi'));
        $this->assertSame(['b' => 1, 'u' => 2, 'k' => 1], countLetters('Buku'));
        $this->assertTrue(isAnagram('Kasur', 'rusak'));
        $this->assertFalse(isAnagram('kopi', 'teh'));
        $this->assertSame([2, 3, 5, 7, 11, 13, 17, 19], array_values(array_filter(range(-1, 20), 'isPrime')));
        $this->assertTrue(isPrime(97));
        $this->assertSame([0, 1, 1, 2, 3, 5, 8], fibonacci(7));
        $this->assertSame([0], fibonacci(1));
        $this->assertSame(120, factorial(5));
        $this->assertSame(1, factorial(0));
        $this->assertSame([1, 2, 5, 9], bubbleSort([5, 1, 9, 2]));
        $this->assertSame([], bubbleSort([]));
        $this->assertSame(7, secondLargest([9, 3, 9, 7]));
        $this->assertNull(secondLargest([4, 4]));
        $this->assertSame([0, 2], findPair([2, 11, 7, 15], 9));
        $this->assertSame([0, 1], findPair([3, 3], 6));
        $this->assertNull(findPair([5, 1], 10));
        $this->assertSame("  *\n ***\n*****", triangle(3));
        $this->assertSame('seribu dua ratus lima puluh', spellNumber(1250));
        $this->assertSame('sebelas', spellNumber(11));
        $this->assertSame('seratus sebelas', spellNumber(111));
        $this->assertSame('dua juta lima ratus tujuh belas ribu', spellNumber(2517000));
        $this->assertSame('tiga miliar satu', spellNumber(3000000001));
    }
}
