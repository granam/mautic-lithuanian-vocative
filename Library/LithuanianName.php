<?php

declare(strict_types=1);

namespace MauticPlugin\GranamLithuanianVocativeBundle\Library;

/**
 * Given names and family names alike take the vocative, Jonas Petrauskas → Jonai Petrauskai.
 */
class LithuanianName
{
    /**
     * Endings of a name in the nominative and the vocative. Names in -jas take -jau as nouns in -jas do
     * (mokytojas → mokytojau). After a vowel the ending is foreign, Andreas or Klaus, and stays.
     */
    private const NAME_ENDINGS = [
        '~(?<=\p{L})jas$~u' => 'jau',
        '~(?<=[^aeiouyąęėįųū])as$~u' => 'ai',
        '~(?<=[^aeoyąęėįųū])us$~u' => 'au',
        '~(?<=[^aeiouyąęėįųū])ys$~u' => 'y',
        '~(?<=[^aeiouyąęėįųū])is$~u' => 'i',
        '~(?<=\p{L})ė$~u' => 'e',
    ];

    /** Common nouns differ from names only in -as, klientas → kliente, svečias → svety */
    private const NOUN_ENDINGS = [
        '~(?<=\p{L})jas$~u' => 'jau',
        '~(?<=\p{L})čias$~u' => 'ty',
        '~(?<=\p{L})džias$~u' => 'dy',
        '~(?<=\p{L})ias$~u' => 'y',
        '~(?<=[^aeiouyąęėįųū])as$~u' => 'e',
    ] + self::NAME_ENDINGS;

    private const MASCULINE_ENDING = '~(?:[^aeiouyąęėįųū](?:as|ys|is)|[^aeoyąęėįųū]us)$~u';

    private const FEMININE_ENDING = '~\p{L}ė$~u';

    /** Weaker than the other endings, Juška is a family name of men */
    private const FEMININE_ENDING_OF_MOST = '~\p{L}a$~u';

    /** Names which their ending does not tell, with their vocative */
    private const NAMES = [
        'alekna' => ['alekna', Gender::Masculine],
        'daukša' => ['daukša', Gender::Masculine],
        'dima' => ['dima', Gender::Masculine],
        'ezra' => ['ezra', Gender::Masculine],
        'ilja' => ['ilja', Gender::Masculine],
        'ilya' => ['ilya', Gender::Masculine],
        'jogaila' => ['jogaila', Gender::Masculine],
        'joshua' => ['joshua', Gender::Masculine],
        'jukna' => ['jukna', Gender::Masculine],
        'juška' => ['juška', Gender::Masculine],
        'kolia' => ['kolia', Gender::Masculine],
        'kolya' => ['kolya', Gender::Masculine],
        'kosta' => ['kosta', Gender::Masculine],
        'kuba' => ['kuba', Gender::Masculine],
        'kudirka' => ['kudirka', Gender::Masculine],
        'luca' => ['luca', Gender::Masculine],
        'luka' => ['luka', Gender::Masculine],
        'mažeika' => ['mažeika', Gender::Masculine],
        'minigaila' => ['minigaila', Gender::Masculine],
        'misha' => ['misha', Gender::Masculine],
        'miša' => ['miša', Gender::Masculine],
        'mozė' => ['moze', Gender::Masculine],
        'nikita' => ['nikita', Gender::Masculine],
        'nikola' => ['nikola', Gender::Masculine],
        'poška' => ['poška', Gender::Masculine],
        'radvila' => ['radvila', Gender::Masculine],
        'skirgaila' => ['skirgaila', Gender::Masculine],
        'vova' => ['vova', Gender::Masculine],
        'boris' => ['boris', Gender::Masculine],
        'chris' => ['chris', Gender::Masculine],
        'curtis' => ['curtis', Gender::Masculine],
        'denis' => ['denis', Gender::Masculine],
        'dennis' => ['dennis', Gender::Masculine],
        'francis' => ['francis', Gender::Masculine],
        'lewis' => ['lewis', Gender::Masculine],
        'morris' => ['morris', Gender::Masculine],
        'travis' => ['travis', Gender::Masculine],
        'agnes' => ['agnes', Gender::Feminine],
        'doris' => ['doris', Gender::Feminine],
        'gladys' => ['gladys', Gender::Feminine],
        'iris' => ['iris', Gender::Feminine],
        'mavis' => ['mavis', Gender::Feminine],
        'phyllis' => ['phyllis', Gender::Feminine],
        'ugnis' => ['ugnie', Gender::Feminine],
        'viltis' => ['viltie', Gender::Feminine],
        'alexis' => ['alexis', null],
        'andrea' => ['andrea', null],
        'saša' => ['saša', null],
        'sasha' => ['sasha', null],
        'ženia' => ['ženia', null],
    ];

    /** Nouns of address, which are not names and take the vocative of nouns: ponas → pone, not ponai */
    private const WORDS_OF_ADDRESS = [
        'ponas' => ['pone', Gender::Masculine],
        'ponia' => ['ponia', Gender::Feminine],
        'panelė' => ['panele', Gender::Feminine],
        'abonentas' => ['abonente', Gender::Masculine],
        'abonentė' => ['abonente', Gender::Feminine],
        'bičiulis' => ['bičiuli', Gender::Masculine],
        'bičiulė' => ['bičiule', Gender::Feminine],
        'daktaras' => ['daktare', Gender::Masculine],
        'daktarė' => ['daktare', Gender::Feminine],
        'draugas' => ['drauge', Gender::Masculine],
        'draugė' => ['drauge', Gender::Feminine],
        'kaimynas' => ['kaimyne', Gender::Masculine],
        'kaimynė' => ['kaimyne', Gender::Feminine],
        'klientas' => ['kliente', Gender::Masculine],
        'klientė' => ['kliente', Gender::Feminine],
        'kolega' => ['kolega', null],
        'kolegė' => ['kolege', Gender::Feminine],
        'pacientas' => ['paciente', Gender::Masculine],
        'pacientė' => ['paciente', Gender::Feminine],
        'savininkas' => ['savininke', Gender::Masculine],
        'savininkė' => ['savininke', Gender::Feminine],
        'studentas' => ['studente', Gender::Masculine],
        'studentė' => ['studente', Gender::Feminine],
        'svečias' => ['svety', Gender::Masculine],
        'viešnia' => ['viešnia', Gender::Feminine],
        'vadovas' => ['vadove', Gender::Masculine],
        'vadovė' => ['vadove', Gender::Feminine],
    ];

    /** Adjectives, which stay in the nominative; a common noun in lower case after one is no name */
    private const ADJECTIVES = [
        'brangus' => Gender::Masculine,
        'brangi' => Gender::Feminine,
        'geras' => Gender::Masculine,
        'gera' => Gender::Feminine,
        'gerbiamas' => Gender::Masculine,
        'gerbiama' => Gender::Feminine,
        'ištikimas' => Gender::Masculine,
        'ištikima' => Gender::Feminine,
        'mielas' => Gender::Masculine,
        'miela' => Gender::Feminine,
        'mylimas' => Gender::Masculine,
        'mylima' => Gender::Feminine,
        'naujas' => Gender::Masculine,
        'nauja' => Gender::Feminine,
        'nuolatinis' => Gender::Masculine,
        'nuolatinė' => Gender::Feminine,
        'šaunus' => Gender::Masculine,
        'šauni' => Gender::Feminine,
        'gražus' => Gender::Masculine,
        'graži' => Gender::Feminine,
        'jaunas' => Gender::Masculine,
        'jauna' => Gender::Feminine,
        'malonus' => Gender::Masculine,
        'maloni' => Gender::Feminine,
        'puikus' => Gender::Masculine,
        'puiki' => Gender::Feminine,
    ];

    private const GREETINGS = [
        'labas' => null,
        'laba' => null,
        'diena' => null,
        'rytas' => null,
        'vakaras' => null,
        'sveikas' => Gender::Masculine,
        'sveika' => Gender::Feminine,
    ];

    private const UNCHANGED_WORDS = self::ADJECTIVES + self::GREETINGS;

    /** Definite adjectives, gerbiamasis or brangioji, are no names */
    private const DEFINITE_ADJECTIVE = '~\p{L}{3}(?:[aiuy]sis|oji)$~u';

    /** Letters with a diacritic written as a letter and a combining mark */
    private const COMPOSED_LETTERS = [
        "a\u{0328}" => 'ą', "c\u{030C}" => 'č', "e\u{0328}" => 'ę', "e\u{0307}" => 'ė', "i\u{0328}" => 'į',
        "s\u{030C}" => 'š', "u\u{0328}" => 'ų', "u\u{0304}" => 'ū', "z\u{030C}" => 'ž',
        "A\u{0328}" => 'Ą', "C\u{030C}" => 'Č', "E\u{0328}" => 'Ę', "E\u{0307}" => 'Ė', "I\u{0328}" => 'Į',
        "S\u{030C}" => 'Š', "U\u{0328}" => 'Ų', "U\u{0304}" => 'Ū', "Z\u{030C}" => 'Ž',
    ];

    /** Combining marks of stress, Jõnas, which dictionaries print; only a converted word loses them, José keeps them */
    private const STRESS_MARKS = ["\u{0300}" => '', "\u{0301}" => '', "\u{0303}" => ''];

    private const WORD = '~[\p{L}\p{M}]+~u';

    private const LATIN_WORD = '~^\p{Latin}+$~u';

    /**
     * @throws \InvalidArgumentException
     */
    public function vocative(string $name): string
    {
        $name = $this->normalize($name);
        \preg_match_all(self::WORD, $name, $matches, \PREG_OFFSET_CAPTURE);
        $vocative = '';
        $end = 0;
        foreach ($matches[0] as $index => [$word, $offset]) {
            $previousWord = $matches[0][$index - 1][0] ?? null;
            $next = $matches[0][$index + 1] ?? null;
            $isBeforeWordOfAddress = $next !== null
                && ($index === 0 || $word === \mb_strtolower($word))
                && \preg_match('~^\s+$~u', \substr($name, $offset + \strlen($word), $next[1] - $offset - \strlen($word))) === 1
                && $this->isWordOfAddress($next[0]);
            $vocative .= \substr($name, $end, $offset - $end)
                . $this->wordVocative($word, $previousWord, $isBeforeWordOfAddress);
            $end = $offset + \strlen($word);
        }

        return $vocative . \substr($name, $end);
    }

    /**
     * A title or an adjective tells the gender best, then the first name with a clear ending, then one in -a.
     *
     * @throws \InvalidArgumentException
     */
    public function gender(string $name): ?Gender
    {
        \preg_match_all(self::WORD, $this->normalize($name), $matches);
        $nameGender = null;
        $weakNameGender = null;
        $isOfBothGenders = false;
        foreach ($matches[0] as $word) {
            $word = \strtr($word, self::STRESS_MARKS);
            $key = \mb_strtolower($word);
            if (\preg_match(self::DEFINITE_ADJECTIVE, $key) === 1) {
                return \str_ends_with($key, 'oji') ? Gender::Feminine : Gender::Masculine;
            }
            if (\array_key_exists($key, self::UNCHANGED_WORDS) || isset(self::WORDS_OF_ADDRESS[$key])) {
                $salutationGender = self::UNCHANGED_WORDS[$key] ?? self::WORDS_OF_ADDRESS[$key][1] ?? null;
                if ($salutationGender !== null) {
                    return $salutationGender;
                }
                continue;
            }
            if ($nameGender !== null || \preg_match(self::LATIN_WORD, $word) !== 1) {
                continue;
            }
            if (\array_key_exists($key, self::NAMES)) {
                $nameGender = self::NAMES[$key][1];
                $isOfBothGenders = $isOfBothGenders || $nameGender === null;
            } elseif (\preg_match(self::MASCULINE_ENDING, $key) === 1) {
                $nameGender = Gender::Masculine;
            } elseif (\preg_match(self::FEMININE_ENDING, $key) === 1) {
                $nameGender = Gender::Feminine;
            } elseif (\preg_match(self::FEMININE_ENDING_OF_MOST, $key) === 1) {
                $weakNameGender ??= Gender::Feminine;
            }
        }

        return $nameGender ?? ($isOfBothGenders ? null : $weakNameGender);
    }

    /**
     * @throws \InvalidArgumentException
     */
    private function normalize(string $name): string
    {
        if (!\mb_check_encoding($name, 'UTF-8')) {
            throw new \InvalidArgumentException('The name is not valid UTF-8: ' . \bin2hex($name));
        }

        return \strtr($name, self::COMPOSED_LETTERS);
    }

    /**
     * @param bool $isBeforeWordOfAddress Puikus in Puikus kliente is an adjective, though not a known one
     */
    private function wordVocative(string $word, ?string $previousWord, bool $isBeforeWordOfAddress): string
    {
        $plainWord = \strtr($word, self::STRESS_MARKS);
        $key = \mb_strtolower($plainWord);
        if (\array_key_exists($key, self::UNCHANGED_WORDS)
            || \preg_match(self::DEFINITE_ADJECTIVE, $key) === 1
            || \preg_match(self::LATIN_WORD, $plainWord) !== 1
            || $isBeforeWordOfAddress
        ) {
            return $word;
        }
        $known = self::WORDS_OF_ADDRESS[$key][0] ?? self::NAMES[$key][0] ?? null;
        if ($known !== null) {
            return $this->copyLetterCase($plainWord, $known);
        }
        $isNounAfterAdjective = $previousWord !== null && $key === $plainWord && $this->isAdjective($previousWord);
        foreach ($isNounAfterAdjective ? self::NOUN_ENDINGS : self::NAME_ENDINGS as $ending => $vocativeEnding) {
            $vocative = \preg_replace($ending, $vocativeEnding, $key, 1, $count);
            if ($count === 1 && $vocative !== null) {
                return $this->copyLetterCase($plainWord, $vocative);
            }
        }

        return $word;
    }

    private function isAdjective(string $word): bool
    {
        $key = \mb_strtolower(\strtr($word, self::STRESS_MARKS));

        return \array_key_exists($key, self::ADJECTIVES) || \preg_match(self::DEFINITE_ADJECTIVE, $key) === 1;
    }

    private function isWordOfAddress(string $word): bool
    {
        $key = \mb_strtolower(\strtr($word, self::STRESS_MARKS));
        foreach (self::WORDS_OF_ADDRESS as $nominative => [$vocative]) {
            if ($key === $nominative || $key === $vocative) {
                return true;
            }
        }

        return false;
    }

    /** JONAS → JONAI, Ponas → Pone, McDonald keeps its capitals */
    private function copyLetterCase(string $original, string $lowerCaseReplacement): string
    {
        if (\mb_strtoupper($original) === $original) {
            return \mb_strtoupper($lowerCaseReplacement);
        }
        $commonLength = \min(\mb_strlen($original), \mb_strlen($lowerCaseReplacement));
        $result = '';
        for ($index = 0; $index < $commonLength; $index++) {
            $originalCharacter = \mb_substr($original, $index, 1);
            $replacementCharacter = \mb_substr($lowerCaseReplacement, $index, 1);
            $result .= \mb_strtolower($originalCharacter) === $replacementCharacter ? $originalCharacter : $replacementCharacter;
        }

        return $result . \mb_substr($lowerCaseReplacement, $commonLength);
    }
}
