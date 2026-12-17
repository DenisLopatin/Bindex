<?php

namespace Bindex\Linguistics;

final class Russian implements Normalizer
{
    private array $pronouns = [
        'a', 'мы', 'я'
    ];

    /** @var Array<string, string> */
    private array $similar = [
        'ё' => 'е'
    ];

    public function remove(array $words): array
    {
        return array_filter($words, fn($word) => !in_array($word, $this->pronouns));
    }

    public function replace(array $words): array
    {
        return array_map(fn($word) => $this->similar[$word] ?? $word, $words);
    }
}
