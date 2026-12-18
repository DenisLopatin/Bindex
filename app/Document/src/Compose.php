<?php

namespace Bindex\Document;

interface Compose
{
    public function addStripper(Stripper $stripper): void;
    public function removeStripper(Stripper $stripper): void;
    public function cleanup(string $html): array;
}
