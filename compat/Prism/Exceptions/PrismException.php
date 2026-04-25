<?php

namespace Prism\Prism\Exceptions;

use RuntimeException;
use Throwable;

class PrismException extends RuntimeException
{
    public static function providerRequestError(string $model, ?Throwable $previous = null): self
    {
        return new self(sprintf('Sending to model %s failed.', $model), previous: $previous);
    }
}
