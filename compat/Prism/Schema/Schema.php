<?php

namespace Prism\Prism\Schema;

abstract class Schema
{
    public function __construct(
        public readonly string $name,
        public readonly string $description,
        public readonly bool $nullable = false,
    ) {}
}
