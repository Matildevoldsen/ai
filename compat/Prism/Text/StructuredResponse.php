<?php

namespace Prism\Prism\Text;

use Prism\Prism\ValueObjects\Usage;

final class StructuredResponse
{
    /**
     * @param  array<string, mixed>  $structured
     */
    public function __construct(
        public readonly array $structured,
        public readonly string $text = '',
        public readonly ?Usage $usage = null,
        public readonly ?ResponseMeta $meta = null,
    ) {}
}
