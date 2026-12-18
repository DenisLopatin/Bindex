<?php

namespace Bindex\Keyboard;

interface Specification
{
    public function analyze(string $phrase);
}
