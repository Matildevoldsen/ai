<?php

namespace Prism\Prism\ValueObjects;

final class Meta
{
    /**
     * @param  array<string, mixed>  $rateLimits
     */
    public function __construct(
        public readonly ?string $id = null,
        public readonly ?string $model = null,
        public readonly array $rateLimits = [],
    ) {}
}
