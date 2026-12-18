<?php

namespace Bindex\Document;

final class Content implements \Countable, \Serializable, \Stringable
{
    public string $text;

    public function get(): string
    {
        return $this->text;
    }

    public function set(string $text): void
    {
        $this->text = $text;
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
