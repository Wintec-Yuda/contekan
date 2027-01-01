<?php

// Jalankan sendiri dengan: php tests/Support/logic.php

function fizzBuzz(int $max): array
{
    $result = [];
    for ($i = 1; $i <= $max; $i++) {
        $result[] = match (true) {
            $i % 15 === 0 => 'FizzBuzz',
            $i % 3 === 0 => 'Fizz',
            $i % 5 === 0 => 'Buzz',
            default => $i,
        };
    }

    return $result;
}

function isPalindrome(string $text): bool
{
    $clean = preg_replace('/[^a-z0-9]/', '', strtolower($text));

    return $clean === strrev($clean);
}

function reverseText(string $text): string
{
    $result = '';
    for ($i = strlen($text) - 1; $i >= 0; $i--) {
        $result .= $text[$i];
    }

    return $result;
}

function countLetters(string $text): array
{
    $counts = [];
    foreach (str_split(strtolower($text)) as $letter) {
        if ($letter === ' ') {
            continue;
        }
        $counts[$letter] = ($counts[$letter] ?? 0) + 1;
    }

    return $counts;
}

function isAnagram(string $first, string $second): bool
{
    $first = str_split(strtolower($first));
    $second = str_split(strtolower($second));
    sort($first);
    sort($second);

    return $first === $second;
}

function isPrime(int $number): bool
{
    if ($number < 2) {
        return false;
    }
    for ($i = 2; $i * $i <= $number; $i++) {
        if ($number % $i === 0) {
            return false;
        }
    }

    return true;
}

function fibonacci(int $count): array
{
    $numbers = [0, 1];
    for ($i = 2; $i < $count; $i++) {
        $numbers[] = $numbers[$i - 1] + $numbers[$i - 2];
    }

    return array_slice($numbers, 0, $count);
}

function factorial(int $number): int
{
    return $number <= 1 ? 1 : $number * factorial($number - 1);
}

function bubbleSort(array $numbers): array
{
    $count = count($numbers);
    for ($i = 0; $i < $count - 1; $i++) {
        for ($j = 0; $j < $count - 1 - $i; $j++) {
            if ($numbers[$j] > $numbers[$j + 1]) {
                [$numbers[$j], $numbers[$j + 1]] = [$numbers[$j + 1], $numbers[$j]]; // tukar
            }
        }
    }

    return $numbers;
}

function secondLargest(array $numbers): ?int
{
    $unique = array_unique($numbers);
    rsort($unique);

    return $unique[1] ?? null;
}

function findPair(array $numbers, int $target): ?array
{
    $seen = [];
    foreach ($numbers as $index => $number) {
        if (isset($seen[$target - $number])) {
            return [$seen[$target - $number], $index];
        }
        $seen[$number] = $index;
    }

    return null;
}

function triangle(int $height): string
{
    $rows = [];
    for ($i = 1; $i <= $height; $i++) {
        $rows[] = str_repeat(' ', $height - $i).str_repeat('*', 2 * $i - 1);
    }

    return implode("\n", $rows);
}

function spellNumber(int $number): string
{
    $words = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];

    return trim(match (true) {
        $number < 12 => $words[$number],
        $number < 20 => spellNumber($number - 10).' belas',
        $number < 100 => spellNumber(intdiv($number, 10)).' puluh '.spellNumber($number % 10),
        $number < 200 => 'seratus '.spellNumber($number - 100),
        $number < 1000 => spellNumber(intdiv($number, 100)).' ratus '.spellNumber($number % 100),
        $number < 2000 => 'seribu '.spellNumber($number - 1000),
        $number < 1_000_000 => spellNumber(intdiv($number, 1000)).' ribu '.spellNumber($number % 1000),
        $number < 1_000_000_000 => spellNumber(intdiv($number, 1_000_000)).' juta '.spellNumber($number % 1_000_000),
        default => spellNumber(intdiv($number, 1_000_000_000)).' miliar '.spellNumber($number % 1_000_000_000),
    });
}

echo implode(', ', fizzBuzz(15)).PHP_EOL;
