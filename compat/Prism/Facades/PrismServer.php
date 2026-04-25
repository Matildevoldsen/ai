<?php

namespace Prism\Prism\Facades;

use Prism\Prism\PrismServer as Registry;

final class PrismServer
{
    public static function register(string $name, callable $resolver): void
    {
        Registry::register($name, $resolver);
    }
}
