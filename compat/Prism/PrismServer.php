<?php

namespace Prism\Prism;

final class PrismServer
{
    /**
     * @var array<string, callable>
     */
    private static array $registrations = [];

    public static function register(string $name, callable $resolver): void
    {
        self::$registrations[$name] = $resolver;
    }

    /**
     * @return array<string, callable>
     */
    public static function all(): array
    {
        return self::$registrations;
    }
}
