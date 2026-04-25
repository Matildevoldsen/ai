<?php

namespace Prism\Prism\Schema;

final class ObjectSchema extends Schema
{
    /**
     * @param  array<int, Schema>  $properties
     * @param  array<int, string>  $requiredFields
     */
    public function __construct(
        string $name,
        string $description,
        public readonly array $properties = [],
        public readonly array $requiredFields = [],
        bool $nullable = false,
    ) {
        parent::__construct($name, $description, $nullable);
    }
}
