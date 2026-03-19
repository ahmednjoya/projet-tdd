<?php

declare(strict_types=1);

namespace Pendu;

final class Game
{
    private string $word;

    private int $maxAttempts;

    private int $remainingAttempts;

    /**
     * @var string[]
     */
    private array $guessedLetters = [];

    public function __construct(Dictionary $dictionary, int $maxAttempts = 7)
    {
        if ($maxAttempts <= 0) {
            throw new \InvalidArgumentException('Le nombre de tentatives doit être positif.');
        }

        $this->word = $dictionary->getRandomWord();
        $this->maxAttempts = $maxAttempts;
        $this->remainingAttempts = $maxAttempts;
    }

    public function getWord(): string
    {
        return $this->word;
    }

    public function getRemainingAttempts(): int
    {
        return $this->remainingAttempts;
    }

    /**
     * @return string[]
     */
    public function getGuessedLetters(): array
    {
        return $this->guessedLetters;
    }

    public function isWon(): bool
    {
        foreach (mb_str_split($this->word) as $letter) {
            if (!in_array($letter, $this->guessedLetters, true)) {
                return false;
            }
        }

        return true;
    }

    public function isLost(): bool
    {
        return $this->remainingAttempts === 0 && !$this->isWon();
    }

    public function isOver(): bool
    {
        return $this->isWon() || $this->isLost();
    }

    public function getMaskedWord(): string
    {
        $masked = [];

        foreach (mb_str_split($this->word) as $letter) {
            if (in_array($letter, $this->guessedLetters, true)) {
                $masked[] = $letter;
            } else {
                $masked[] = '_';
            }
        }

        return implode(' ', $masked);
    }

    public function guess(string $letter): void
    {
        if ($this->isOver()) {
            return;
        }

        $letter = mb_strtolower(trim($letter));

        if ($letter === '' || !preg_match('/^[a-zàâçéèêëîïôûùüÿñæœ]$/u', $letter)) {
            return;
        }

        if (in_array($letter, $this->guessedLetters, true)) {
            return;
        }

        $this->guessedLetters[] = $letter;

        if (!str_contains($this->word, $letter)) {
            $this->remainingAttempts--;
        }
    }
}

