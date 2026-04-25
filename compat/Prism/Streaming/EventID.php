<?php

namespace Prism\Prism\Streaming;

use Illuminate\Support\Str;

final class EventID
{
    public static function generate(): string
    {
        return (string) Str::uuid();
    }
}
