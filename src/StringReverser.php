<?php

declare(strict_types=1);

namespace App;

final readonly class StringReverser
{
    private const string WORDS_REGEXP = '/([\p{L}\']+)/u';

    private const string LETTERS_REGEXP = '/[\p{L}]/u';

    public static function reverseLettersInWords(string $text): string
    {
        return preg_replace_callback(self::WORDS_REGEXP, function($matches) {
            $word = $matches[1];
            return self::reverseWordPreservingCase($word);
        }, $text);
    }

    private static function reverseWordPreservingCase(string $word): string
    {
        $data = self::parseWordIntoLetters($word);
        $letters = $data['letters'];
        $caseMap = $data['caseMap'];

        $reversedLetters = array_reverse($letters);

        return self::returnRegister($word, $caseMap, $reversedLetters);
    }

    /**
     * @return array{
     *     letters: string[],
     *     caseMap: array<array{
     *         position: int,
     *         isUpper: bool
     *     }>
     * }
     */
    private static function parseWordIntoLetters(string $word): array
    {
        $letters = [];
        $caseMap = [];
        for ($i = 0; $i < mb_strlen($word); $i++) {
            $char = mb_substr($word, $i, 1);
            if (self::isLetter($char)) {
                $letters[] = $char;
                $caseMap[] = [
                    'position' => $i,
                    'isUpper' => mb_strtolower($char) !== $char
                ];
            }
        }

        return ['letters' => $letters, 'caseMap' => $caseMap];
    }

    private static function returnRegister(
        string $word,
        array $caseMap,
        array $reversedLetters
    ): string
    {
        $result = '';
        $letterIndex = 0;

        for ($i = 0; $i < mb_strlen($word); $i++) {
            $originalChar = mb_substr($word, $i, 1);

            if (self::isLetter($originalChar)) {
                $newChar = $reversedLetters[$letterIndex];

                if ($caseMap[$letterIndex]['isUpper']) {
                    $result .= mb_strtoupper($newChar);
                } else {
                    $result .= mb_strtolower($newChar);
                }

                $letterIndex++;
            } else {
                $result .= $originalChar;
            }
        }

        return $result;
    }

    private static function isLetter(string $char): bool
    {
        return preg_match(self::LETTERS_REGEXP, $char) === 1;
    }
}