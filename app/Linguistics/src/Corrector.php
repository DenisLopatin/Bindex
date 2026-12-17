<?php

namespace Bindex\Linguistics;

final class Corrector
{
    public function correct(array $words): array
    {
        return array_filter($words, fn($word) => $word);
    }
}
