<?php

namespace Bindex\Linguistics;

interface Philologist
{
    public function expertize(string $words): Journal;
}
