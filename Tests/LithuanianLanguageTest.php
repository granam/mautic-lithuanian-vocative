<?php
namespace MauticPlugin\GranamLithuanianVocativeBundle\Tests;

use MauticPlugin\GranamLithuanianVocativeBundle\Core\Language\Gender;
use MauticPlugin\GranamLithuanianVocativeBundle\LithuanianLanguage;
use PHPUnit\Framework\TestCase;

class LithuanianLanguageTest extends TestCase
{
    /**
     * @test
     * @dataProvider provideName
     */
    public function Name_is_converted(string $name, string $vocative, ?Gender $gender): void
    {
        $language = new LithuanianLanguage();
        self::assertSame($vocative, $language->toVocative($name));
        self::assertSame($gender, $language->getGender($name));
    }

    /** @return array<array{string, string, Gender|null}> */
    public static function provideName(): array
    {
        return [
            ['Jonas', 'Jonai', Gender::Male],
            ['Eglė', 'Egle', Gender::Female],
            ['Darius Petrauskas', 'Dariau Petrauskai', Gender::Male],
            ['Ona Petrauskienė', 'Ona Petrauskiene', Gender::Female],
            ['JONAS', 'JONAI', Gender::Male],
            ['Gerbiamas ponas', 'Gerbiamas pone', Gender::Male],
            ['Mielas draugas', 'Mielas drauge', Gender::Male],
            ['ponia Ona', 'ponia Ona', Gender::Female],
            ['John', 'John', null],
            ['Олександр', 'Олександр', null],
            'no letter, so the alias for an empty name is used' => ['123', '', null],
            ['-', '', null],
        ];
    }
}
