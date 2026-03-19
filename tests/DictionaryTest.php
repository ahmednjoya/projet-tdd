<?php

declare(strict_types=1);

namespace Pendu\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Pendu\Dictionary;

final class DictionaryTest extends TestCase
{
    public function testCannotCreateEmptyDictionary(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Dictionary([]);
    }

    public function testRemovesInvalidAndDuplicateWords(): void
    {
        $dictionary = new Dictionary([
            ' Pomme ',
            'banane',
            'banane',
            'poire1',
            '',
        ]);

        $all = $dictionary->all();

        $this->assertSame(['pomme', 'banane'], $all);
    }

    public function testRandomWordAlwaysComesFromDictionary(): void
    {
        $words = ['pomme', 'banane', 'poire'];
        $dictionary = new Dictionary($words);

        for ($i = 0; $i < 50; $i++) {
            $word = $dictionary->getRandomWord();
            $this->assertContains($word, $words);
        }
    }
}

