<?php

namespace Bindex\Linguistics;

final class Redactor
{
    public function redact(array $words): array
    {
        return array_filter($words, fn($word) => $word);
    }
}
