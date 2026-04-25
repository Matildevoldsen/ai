<?php

namespace Prism\Prism;

use Closure;
use JsonException;
use Prism\Prism\ValueObjects\ToolOutput;

class Tool
{
    protected string $name = '';

    protected string $description = '';

    /**
     * @var array<string, array<string, mixed>>
     */
    protected array $parameters = [];

    /**
     * @var list<string>
     */
    protected array $requiredParameters = [];

    protected ?Closure $handler = null;

    public function as(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function for(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function using(callable $handler): static
    {
        $this->handler = $handler instanceof Closure ? $handler : Closure::fromCallable($handler);

        return $this;
    }

    public function withStringParameter(string $name, string $description, bool $required = true): static
    {
        return $this->defineParameter($name, 'string', $description, $required);
    }

    public function withNumberParameter(string $name, string $description, bool $required = true): static
    {
        return $this->defineParameter($name, 'number', $description, $required);
    }

    public function withBooleanParameter(string $name, string $description, bool $required = true): static
    {
        return $this->defineParameter($name, 'boolean', $description, $required);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function description(): string
    {
        return $this->description;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function parametersAsArray(): array
    {
        return $this->parameters;
    }

    /**
     * @return list<string>
     */
    public function requiredParameters(): array
    {
        return $this->requiredParameters;
    }

    public function handle(float|int|string ...$args): string|ToolOutput
    {
        if (! $this->handler instanceof Closure) {
            throw new JsonException('Tool handler is not configured.');
        }

        return ($this->handler)(...$args);
    }

    private function defineParameter(string $name, string $type, string $description, bool $required): static
    {
        $this->parameters[$name] = [
            'type' => $type,
            'description' => $description,
            'required' => $required,
        ];

        if ($required) {
            $this->requiredParameters[] = $name;
        }

        return $this;
    }
}
