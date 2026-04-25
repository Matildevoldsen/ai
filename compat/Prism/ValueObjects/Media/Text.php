<?php

namespace Prism\Prism\ValueObjects\Media;

final class Text
{
    public function __construct(
        public readonly string $text,
    ) {}
}
