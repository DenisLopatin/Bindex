<?php

namespace Bindex\Linguistics;

interface Normalizer
{
    public function remove(array $words): array;
    public function replace(array $words): array;
}
