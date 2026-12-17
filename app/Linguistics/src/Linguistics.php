<?php

namespace Bindex\Linguistics;

final class Linguistics
{
    public function __construct(private Philologist $linguistics)
    {
    }

    public function setLinguistics(Philologist $linguistics): void
    {
        $this->linguistics = $linguistics;
    }

    public function expertize(string $words): Journal
    {
        return $this->linguistics->expertize($words);
    }
}
