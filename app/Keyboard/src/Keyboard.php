<?php

namespace Bindex\Keyboard;

final class Keyboard
{
    /** @var Array<Specification> $keyboards */
    private array $specifications = [];

    public function addSpecification(Specification $specification): void
    {
        $this->specifications[$specification::class] = $specification;
    }

    public function switch(string $phrase): string
    {
        foreach ($this->specifications as $specification) {
            $switched = $specification->analyze($phrase);

            if ($switched !== $phrase) {
                return $switched;
            }
        }

        return $phrase;
    }
}
