<?php

declare(strict_types=1);

namespace Pendu;

use InvalidArgumentException;

class Dictionary
{
    /**
     * @var string[]
     */
    private array $words;

    /**
     * @param string[] $words
     */
    public function __construct(array $words)
    {
        if ($words === []) {
            throw new InvalidArgumentException('Le dictionnaire ne peut pas être vide.');
        }

        $normalized = [];

        foreach ($words as $word) {
            $word = mb_strtolower(trim($word));

            if ($word === '') {
                continue;
            }

            if (!ctype_alpha($word)) {
                continue;
            }

            $normalized[] = $word;
        }

        if ($normalized === []) {
            throw new InvalidArgumentException('Aucun mot valide dans le dictionnaire.');
        }

        $this->words = array_values(array_unique($normalized));
    }

    public function getRandomWord(): string
    {
        $index = random_int(0, count($this->words) - 1);

        return $this->words[$index];
    }

    /**
     * @return string[]
     */
    public function all(): array
    {
        return $this->words;
    }
}

