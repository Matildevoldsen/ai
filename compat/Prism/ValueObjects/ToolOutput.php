<?php

namespace Prism\Prism\ValueObjects;

final class ToolOutput
{
    /**
     * @param  array<int, mixed>  $artifacts
     */
    public function __construct(
        public readonly string $result,
        public readonly array $artifacts = [],
    ) {}
}
