<?php

namespace Bindex\Linguistics;

final class Packer
{
    public function pack(string $words, $separator = " "): array
    {
        return explode($separator, $words);
    }
}
