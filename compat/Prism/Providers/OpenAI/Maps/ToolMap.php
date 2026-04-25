<?php

namespace Prism\Prism\Providers\OpenAI\Maps;

use Prism\Prism\Tool;

final class ToolMap
{
    /**
     * @param  array<int, Tool>  $tools
     * @return array<int, array<string, mixed>>
     */
    public static function Map(array $tools): array
    {
        return array_map(static function (Tool $tool): array {
            return [
                'type' => 'function',
                'function' => [
                    'name' => $tool->name(),
                    'description' => $tool->description(),
                    'parameters' => [
                        'type' => 'object',
                        'properties' => array_map(
                            static fn (array $definition): array => array_filter([
                                'type' => $definition['type'] ?? 'string',
                                'description' => $definition['description'] ?? null,
                            ]),
                            $tool->parametersAsArray(),
                        ),
                        'required' => $tool->requiredParameters(),
                    ],
                ],
            ];
        }, $tools);
    }
}
