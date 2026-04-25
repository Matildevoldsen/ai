<?php

namespace Prism\Prism\Schema;

final class ArraySchema extends Schema
{
    public function __construct(
        string $name,
        string $description,
        public readonly Schema $items,
        bool $nullable = false,
    ) {
        parent::__construct($name, $description, $nullable);
    }
}
