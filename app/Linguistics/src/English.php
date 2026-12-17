<?php

namespace Bindex\Linguistics;

final class English implements Normalizer
{
    private array $pronouns = [
        'i', 'am', 'we'
    ];

    /** @var Array<string, string> */
    private array $similar = [
        '' => ''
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
