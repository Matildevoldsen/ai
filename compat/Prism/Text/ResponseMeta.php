<?php

namespace Prism\Prism\Text;

final class ResponseMeta
{
    public function __construct(
        public readonly ?string $model = null,
    ) {}
}
