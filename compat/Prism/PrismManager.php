<?php

namespace Prism\Prism;

final class PrismManager
{
    /**
     * @var array<string, callable>
     */
    private array $extensions = [];

    public function extend(string $name, callable $resolver): void
    {
        $this->extensions[$name] = $resolver;
    }

    public function hasExtension(string $name): bool
    {
        return array_key_exists($name, $this->extensions);
    }
}
