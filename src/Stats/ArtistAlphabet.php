<?php

declare(strict_types=1);

namespace App\Stats;

use function Symfony\Component\String\u;

final class ArtistAlphabet
{
    /**
     * @param iterable<int|string> $names
     *
     * @return array{letters: array<string, list<string>>, filled: int}
     */
    public static function fromNames(iterable $names): array
    {
        $letters = array_fill_keys(range('A', 'Z'), []);

        foreach ($names as $name) {
            $name = (string) $name;
            if (preg_match('/[\p{L}\p{N}]/u', $name, $match) !== 1) {
                continue;
            }

            $initial = u($match[0])->ascii()->upper()->toString()[0] ?? '';
            if (isset($letters[$initial])) {
                $letters[$initial][] = $name;
            }
        }

        foreach ($letters as &$artists) {
            usort($artists, 'strnatcasecmp');
        }
        unset($artists);

        return ['letters' => $letters, 'filled' => count(array_filter($letters))];
    }
}
