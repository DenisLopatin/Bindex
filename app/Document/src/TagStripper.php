<?php

namespace Bindex\Document;

final class TagStripper implements Stripper
{
    public function strip(string $html): string
    {
        return preg_replace('#<[^>]*>#', '', $html)
                |> (fn($html) => preg_split('/\s+/', $html, -1, PREG_SPLIT_NO_EMPTY))
                |> (fn($arr) => implode(' ', $arr));
    }
}
