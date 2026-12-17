<?php

namespace Bindex\Linguistics;

final class Journal implements \Iterator, \Countable, \Serializable, \Stringable
{
    /** @var Array<string> $words */
    private array $words = [];

    public function get(): array
    {
        return $this->words;
    }

    public function set(array $words): void
    {
        $this->words = $words;
    }

    public function current(): mixed
    {
        // TODO: Implement current() method.
    }

    public function next(): void
    {
        // TODO: Implement next() method.
    }

    public function key(): mixed
    {
        // TODO: Implement key() method.
    }

    public function valid(): bool
    {
        // TODO: Implement valid() method.
    }

    public function rewind(): void
    {
        // TODO: Implement rewind() method.
    }

    public function serialize()
    {
        // TODO: Implement serialize() method.
    }

    public function unserialize(string $data)
    {
        // TODO: Implement unserialize() method.
    }

    public function count(): int
    {
        // TODO: Implement count() method.
    }

    public function __toString(): string
    {
        // TODO: Implement __toString() method.
    }

    public function __serialize(): array
    {
        // TODO: Implement __serialize() method.
    }

    public function __unserialize(array $data): void
    {
        // TODO: Implement __unserialize() method.
    }
}
