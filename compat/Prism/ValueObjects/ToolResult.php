<?php

namespace Prism\Prism\ValueObjects;

final class ToolResult
{
    /**
     * @param  array<string, mixed>  $args
     */
    public function __construct(
        public readonly string $toolCallId,
        public readonly string $toolName,
        public readonly array $args,
        public readonly mixed $result,
        public readonly ?string $resultId = null,
    ) {
        $this->arguments = $args;
    }

    /**
     * @var array<string, mixed>
     */
    public readonly array $arguments;
}
