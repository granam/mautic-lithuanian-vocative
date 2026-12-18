<?php
namespace MauticPlugin\GranamLithuanianVocativeBundle;

use MauticPlugin\GranamLithuanianVocativeBundle\Core\Language\Gender;
use MauticPlugin\GranamLithuanianVocativeBundle\Core\Language\Language;
use MauticPlugin\GranamLithuanianVocativeBundle\Library\Gender as LithuanianGender;
use MauticPlugin\GranamLithuanianVocativeBundle\Library\LithuanianName;

class LithuanianLanguage implements Language
{
    private readonly LithuanianName $lithuanianName;

    public function __construct()
    {
        $this->lithuanianName = new LithuanianName();
    }

    public function toVocative(string $name): string
    {
        return \preg_match('~\p{L}~u', $name) === 1 ? $this->lithuanianName->vocative($name) : '';
    }

    public function getGender(string $name): ?Gender
    {
        return match ($this->lithuanianName->gender($name)) {
            LithuanianGender::Masculine => Gender::Male,
            LithuanianGender::Feminine => Gender::Female,
            null => null,
        };
    }
}
