<?php

namespace Prism\Prism\ValueObjects\Messages;

use Prism\Prism\Contracts\Message;

final class ToolResultMessage implements Message
{
    /**
     * @param  array<int, mixed>  $toolResults
     */
    public function __construct(
        public readonly array $toolResults,
    ) {}

    public function role(): string
    {
        return 'tool_result';
    }

    public function text(): string
    {
        return '';
    }
}
