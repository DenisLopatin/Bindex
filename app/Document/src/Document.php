<?php

namespace Bindex\Document;

class Document implements Compose
{
    /** @var Array<Stripper> $strippers */
    private array $strippers = [];

    public function addStripper(Stripper $stripper): void
    {
        $this->strippers[$stripper::class] = $stripper;
    }

    public function removeStripper(Stripper $stripper): void
    {
        unset($this->strippers[$stripper::class]);
    }

    public function cleanup(string $html): string
    {
        return array_map(fn(Stripper $stripper) => $stripper->strip($html), $this->strippers);
    }
}
