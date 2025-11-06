<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\StringReverser;

class StringReverserTest extends TestCase
{
    /**
     * @dataProvider provideSimpleWords
     */
    public function testSimpleWords(string $input, string $expected): void
    {
        $this->assertSame($expected, StringReverser::reverseLettersInWords($input));
    }

    public static function provideSimpleWords(): array
    {
        return [
            ['Cat', 'Tac'],
            ['Мышь', 'Ьшым'],
            ['houSe', 'esuOh'],
            ['домИК', 'кимОД'],
            ['elEpHant', 'tnAhPele'],
        ];
    }

    /**
     * @dataProvider provideWordsWithPunctuation
     */
    public function testWordsWithPunctuation(string $input, string $expected): void
    {
        $this->assertSame($expected, StringReverser::reverseLettersInWords($input));
    }

    public static function provideWordsWithPunctuation(): array
    {
        return [
            ['cat,', 'tac,'],
            ['Зима:', 'Амиз:'],
            ["is 'cold' now", "si 'dloc' won"],
            ['это «Так» "просто"', 'отэ «Кат» "отсорп"'],
        ];
    }

    /**
     * @dataProvider provideCompoundWords
     */
    public function testCompoundWords(string $input, string $expected): void
    {
        $this->assertSame($expected, StringReverser::reverseLettersInWords($input));
    }

    public static function provideCompoundWords(): array
    {
        return [
            ['third-part', 'driht-trap'],
            ['can`t', 'nac`t'],
        ];
    }

    /**
     * @dataProvider provideEdgeCases
     */
    public function testEdgeCases(string $input, string $expected): void
    {
        $this->assertSame($expected, StringReverser::reverseLettersInWords($input));
    }

    public static function provideEdgeCases(): array
    {
        return [
            ['', ''],
            ['123', '123'],
            ['!@#', '!@#'],
            ['a', 'a'],
            ['A', 'A'],
        ];
    }

    /**
     * @dataProvider provideMixedLanguages
     */
    public function testMixedLanguages(string $input, string $expected): void
    {
        $this->assertSame($expected, StringReverser::reverseLettersInWords($input));
    }

    public static function provideMixedLanguages(): array
    {
        return [
            ['HelloМир', 'РимolLeh'],
            ['café', 'éfac'],
        ];
    }

    /**
     * @dataProvider provideMultipleWords
     */
    public function testMultipleWords(string $input, string $expected): void
    {
        $this->assertSame($expected, StringReverser::reverseLettersInWords($input));
    }

    public static function provideMultipleWords(): array
    {
        return [
            ['Hello World', 'Olleh Dlrow'],
            ['Привет Мир', 'Тевирп Рим'],
            ['PHP is great', 'PHP si taerg'],
        ];
    }
}