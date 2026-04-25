<?php

namespace Prism\Prism\Support;

use Laravel\Ai\Enums\Lab;
use Prism\Prism\Enums\Provider;

final class ProviderResolver
{
    public static function toLaravelAi(Provider|string $provider): Lab|string
    {
        $value = $provider instanceof Provider ? $provider->value : $provider;

        return Lab::tryFrom($value) ?? $value;
    }

    public static function key(Provider|string $provider): string
    {
        return $provider instanceof Provider ? $provider->value : $provider;
    }
}
