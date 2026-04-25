<?php

namespace Prism\Prism\Support;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool as LaravelAiTool;
use Laravel\Ai\Tools\Request;
use Prism\Prism\Tool;
use Prism\Prism\ValueObjects\ToolOutput;

final class LaravelAiToolBridge implements LaravelAiTool
{
    public function __construct(
        private readonly Tool $tool,
    ) {}

    public function description(): string
    {
        return $this->tool->description();
    }

    public function handle(Request $request): string
    {
        $arguments = array_values(array_map(
            fn (mixed $value): float|int|string => $this->normalizeArgument($value),
            $request->toArray(),
        ));

        $result = $this->tool->handle(...$arguments);

        return $result instanceof ToolOutput ? $result->result : $result;
    }

    public function schema(JsonSchema $schema): array
    {
        $fields = [];

        foreach ($this->tool->parametersAsArray() as $name => $definition) {
            $type = match ($definition['type'] ?? 'string') {
                'boolean' => $schema->boolean(),
                'number' => $schema->number(),
            default => $schema->string(),
        };

            $type->description(is_string($definition['description'] ?? null) ? $definition['description'] : '');

            if (($definition['required'] ?? false) === true) {
                $type->required();
            }

            $fields[$name] = $type;
        }

        return $fields;
    }

    private function normalizeArgument(mixed $value): float|int|string
    {
        return match (true) {
            is_string($value), is_int($value), is_float($value) => $value,
            is_bool($value) => $value ? 'true' : 'false',
            default => json_encode($value, JSON_THROW_ON_ERROR),
        };
    }
}
