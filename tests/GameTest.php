<?php

declare(strict_types=1);

namespace Pendu\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Pendu\Dictionary;
use Pendu\Game;

final class GameTest extends TestCase
{
    private function createGameWithFixedWord(string $word, int $maxAttempts = 7): Game
    {
        $dictionary = $this->createMock(Dictionary::class);
        $dictionary
            ->method('getRandomWord')
            ->willReturn($word);

        return new Game($dictionary, $maxAttempts);
    }

    public function testGameStartsWithMaskedWordAndMaxAttempts(): void
    {
        $game = $this->createGameWithFixedWord('pomme', 7);

        $this->assertSame('pomme', $game->getWord());
        $this->assertSame(7, $game->getRemainingAttempts());
        $this->assertSame('_ _ _ _ _', $game->getMaskedWord());
        $this->assertFalse($game->isWon());
        $this->assertFalse($game->isLost());
        $this->assertFalse($game->isOver());
    }

    public function testCorrectGuessRevealsLetter(): void
    {
        $game = $this->createGameWithFixedWord('pomme', 7);

        $game->guess('p');

        $this->assertSame('p _ _ _ _', $game->getMaskedWord());
        $this->assertSame(7, $game->getRemainingAttempts());
        $this->assertFalse($game->isWon());
        $this->assertFalse($game->isLost());
    }

    public function testCorrectGuessRevealsAllOccurrences(): void
    {
        $game = $this->createGameWithFixedWord('pomme', 7);

        $game->guess('m');

        $this->assertSame('_ _ m m _', $game->getMaskedWord());
        $this->assertSame(7, $game->getRemainingAttempts());
    }

    public function testIncorrectGuessReducesRemainingAttempts(): void
    {
        $game = $this->createGameWithFixedWord('pomme', 3);

        $game->guess('z');

        $this->assertSame(2, $game->getRemainingAttempts());
        $this->assertSame('_ _ _ _ _', $game->getMaskedWord());
    }

    public function testGuessingSameLetterTwiceDoesNotReduceAttempts(): void
    {
        $game = $this->createGameWithFixedWord('pomme', 3);

        $game->guess('z');
        $game->guess('z');

        $this->assertSame(2, $game->getRemainingAttempts());
    }

    public function testGameIsWonWhenAllLettersGuessed(): void
    {
        $game = $this->createGameWithFixedWord('pomme', 7);

        $game->guess('p');
        $game->guess('o');
        $game->guess('m');
        $game->guess('e');

        $this->assertTrue($game->isWon());
        $this->assertTrue($game->isOver());
        $this->assertFalse($game->isLost());
    }

    public function testGameIsLostWhenNoAttemptsRemain(): void
    {
        $game = $this->createGameWithFixedWord('pomme', 2);

        $game->guess('z');
        $game->guess('y');

        $this->assertTrue($game->isLost());
        $this->assertTrue($game->isOver());
        $this->assertFalse($game->isWon());
    }

    public function testGuessIsCaseInsensitive(): void
    {
        $game = $this->createGameWithFixedWord('pomme', 7);

        $game->guess('P');

        $this->assertSame('p _ _ _ _', $game->getMaskedWord());
    }

    public function testInvalidLetterDoesNothing(): void
    {
        $game = $this->createGameWithFixedWord('pomme', 3);

        $game->guess('1');
        $game->guess('');
        $game->guess(' ');

        $this->assertSame(3, $game->getRemainingAttempts());
        $this->assertSame('_ _ _ _ _', $game->getMaskedWord());
    }

    public function testCannotCreateGameWithNonPositiveAttempts(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $dictionary = $this->createMock(Dictionary::class);
        $dictionary
            ->method('getRandomWord')
            ->willReturn('pomme');

        new Game($dictionary, 0);
    }
}

