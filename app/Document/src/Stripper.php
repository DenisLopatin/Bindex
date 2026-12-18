<?php

namespace Bindex\Document;

interface Stripper
{
    public function strip(string $html): string;
}
