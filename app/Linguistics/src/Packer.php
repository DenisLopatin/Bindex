<?php

namespace Bindex\Linguistics;

final class Packer
{
    public function pack(string $text): array
    {
        return [...array_filter(explode(" ", $text), fn(string $word) => !empty($word))];
    }
}
