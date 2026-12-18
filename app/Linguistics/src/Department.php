<?php

namespace Bindex\Linguistics;

final readonly class Department implements Philologist
{
    public function __construct(private Packer $packer, private Corrector $corrector, private Normalizer $normalizer, private Journal $journal)
    {
    }

    public function expertize(string $words): Journal
    {
        $this->packer->pack($words)
            |> $this->corrector->correct(...)
            |> $this->normalizer->remove(...)
            |> $this->normalizer->replace(...)
            |> $this->journal->set(...);

        return $this->journal;
    }
}
